<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Badge;
use App\Models\Certificat;
use App\Models\Event;
use App\Models\Registration;
use App\Models\TicketType;
use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Color\Color;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class RegistrationController extends Controller
{
    public function create(Request $request): View
    {
        $events = Event::published()
            ->upcoming()
            ->with('category')
            ->withRegistrationStats()
            ->orderBy('start_date')
            ->get()
            ->filter(fn (Event $event) => $event->canRegister())
            ->values();

        $selectedEvent = null;

        if ($request->filled('event')) {
            $selectedEvent = $events->firstWhere('slug', $request->input('event'));
        }

        if (! $selectedEvent) {
            $selectedEvent = $events->first();
        }

        $ticketTypes = TicketType::active()->get();

        return view('registrations.create', compact('events', 'selectedEvent', 'ticketTypes'));
    }

    public function store(RegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $email = strtolower(trim($data['email']));

        // Verrouille l'événement le temps de l'inscription pour éviter
        // la surréservation en cas de requêtes concurrentes.
        $registration = DB::transaction(function () use ($data, $email): Registration {
            $event = Event::query()->whereKey($data['event_id'])->lockForUpdate()->firstOrFail();
            $ticket = TicketType::query()->whereKey($data['ticket_type_id'])->firstOrFail();

            $participants = max(1, (int) $data['participants_count']);

            if (! $event->canRegister() || ! $ticket->is_active) {
                throw ValidationException::withMessages([
                    'event_id' => 'Inscriptions fermées pour cet événement.',
                ]);
            }

            if ($participants > $ticket->max_people) {
                throw ValidationException::withMessages([
                    'participants_count' => "{$ticket->name} : {$ticket->max_people} participant(s) max.",
                ]);
            }

            $remainingSeats = $event->remainingSeats();

            if ($participants > $remainingSeats) {
                throw ValidationException::withMessages([
                    'participants_count' => "Plus que {$remainingSeats} place(s).",
                ]);
            }

            $alreadyRegistered = $event->registrations()
                ->where('email', $email)
                ->where('status', '!=', 'cancelled')
                ->exists();

            if ($alreadyRegistered) {
                throw ValidationException::withMessages([
                    'email' => 'Déjà inscrit à cet événement.',
                ]);
            }

            $amount = (float) $ticket->price * $participants;

            // Une inscription annulée peut être réactivée.
            $registration = Registration::query()
                ->where('event_id', $event->id)
                ->where('email', $email)
                ->where('status', 'cancelled')
                ->first();

            $attributes = [
                'event_id' => $event->id,
                'ticket_type_id' => $ticket->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $email,
                'phone' => $data['phone'],
                'institution' => $data['institution'] ?? null,
                'study_level' => $data['study_level'] ?? null,
                'participants_count' => $participants,
                'amount' => $amount,
                'status' => $amount > 0 ? 'pending' : 'confirmed',
                'payment_status' => $amount > 0 ? 'pending' : 'paid',
                'message' => $data['message'] ?? null,
            ];

            // Rattache au compte du participant.
            if (auth()->check() && auth()->user()->isParticipant()) {
                $attributes['user_id'] = auth()->id();
            }

            if ($registration !== null) {
                $registration->update($attributes);
            } else {
                $registration = Registration::create($attributes);
            }

            // Le badge est disponible dès que l'inscription est confirmée.
            if ($registration->status === 'confirmed') {
                Badge::genererPour($registration);
            }

            return $registration;
        });

        // Le visiteur garde l'accès via la session.
        if (! auth()->check()) {
            session()->push('guest_registrations', $registration->reference);
        }

        return redirect()
            ->route('registrations.show', $registration)
            ->with('success', 'Inscription enregistrée.');
    }

    public function show(Registration $registration): View
    {
        $this->abortUnlessAccessible($registration);

        $registration->load(['event.category', 'ticketType', 'badge', 'certificat']);

        $badge = null;
        $qrCode = null;

        if ($registration->status === 'confirmed') {
            // Filet de sécurité pour les inscriptions créées avant cette amélioration.
            $badge = $registration->badge ?: Badge::genererPour($registration);
            $qrCode = $this->qrCodeImage($badge->qr_code);
        }

        return view('registrations.show', compact('registration', 'badge', 'qrCode'));
    }

    /**
     * Badge imprimable.
     */
    public function badge(Registration $registration): View
    {
        $this->abortUnlessAccessible($registration);

        abort_unless($registration->status === 'confirmed', 403, 'Badge réservé aux inscriptions confirmées.');

        $registration->load(['event.salle', 'ticketType']);
        $badge = $registration->badge ?: Badge::genererPour($registration);

        return view('registrations.badge', compact('registration', 'badge'));
    }

    /**
     * Badge en PDF.
     */
    public function badgePdf(Registration $registration): Response
    {
        $this->abortUnlessAccessible($registration);

        abort_unless($registration->status === 'confirmed', 403, 'Badge réservé aux inscriptions confirmées.');

        $registration->load(['event.salle', 'ticketType']);
        $badge = $registration->badge ?: Badge::genererPour($registration);
        $qrCode = $this->qrCodeImage($badge->qr_code);

        $html = view('registrations.pdf.badge', compact('registration', 'badge', 'qrCode'))->render();

        return $this->pdfResponse(
            $html,
            'badge-'.$registration->reference.'.pdf',
            'A6',
            'portrait',
        );
    }

    /**
     * Certificat imprimable.
     */
    public function certificat(Registration $registration): View
    {
        $this->abortUnlessAccessible($registration);

        abort_unless(
            $registration->canGetCertificate(),
            403,
            'Certificat disponible uniquement après confirmation de votre présence par l\'organisateur.',
        );

        $registration->load(['event', 'ticketType']);
        $certificat = $registration->certificat ?: Certificat::genererPour($registration);

        return view('registrations.certificat', compact('registration', 'certificat'));
    }

    /**
     * Certificat en PDF.
     */
    public function certificatPdf(Registration $registration): Response
    {
        $this->abortUnlessAccessible($registration);

        abort_unless(
            $registration->canGetCertificate(),
            403,
            'Certificat disponible uniquement après confirmation de votre présence par l\'organisateur.',
        );

        $registration->load(['event', 'ticketType']);
        $certificat = $registration->certificat ?: Certificat::genererPour($registration);

        $html = view('registrations.pdf.certificat', compact('registration', 'certificat'))->render();

        return $this->pdfResponse(
            $html,
            'certificat-'.$registration->reference.'.pdf',
            'A4',
            'landscape',
        );
    }

    public function cancel(Registration $registration): RedirectResponse
    {
        $this->abortUnlessAccessible($registration);

        if ($registration->status === 'cancelled') {
            return back()->with('error', 'Inscription déjà annulée.');
        }

        $registration->update([
            'status' => 'cancelled',
            'payment_status' => $registration->payment_status === 'paid' ? 'refunded' : $registration->payment_status,
        ]);

        return redirect()
            ->route('registrations.show', $registration)
            ->with('success', 'Inscription annulée.');
    }

    /**
     * Accès : participant, gestionnaire ou visiteur.
     */
    protected function abortUnlessAccessible(Registration $registration): void
    {
        $user = auth()->user();
        $guestRegistrations = session('guest_registrations', []);

        $isOwner = $user !== null && $registration->isOwnedBy($user);
        $isStaff = $registration->isManagedBy($user);
        $isGuest = $user === null
            && is_array($guestRegistrations)
            && in_array($registration->reference, $guestRegistrations, true);

        abort_unless($isOwner || $isStaff || $isGuest, 403, 'Accès refusé.');
    }

    /**
     * QR code intégré au PDF.
     */
    protected function qrCodeImage(string $code): string
    {
        $result = (new Builder)->build(
            data: $code,
            size: 320,
            margin: 0,
            foregroundColor: new Color(58, 43, 49),
            backgroundColor: new Color(255, 255, 255),
        );

        return $result->getDataUri();
    }

    /**
     * Convertit une vue en PDF.
     */
    protected function pdfResponse(string $html, string $filename, string $paper, string $orientation): Response
    {
        $options = new Options;
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isRemoteEnabled', true);
        $options->set('chroot', public_path());

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper($paper, $orientation);
        $dompdf->render();

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
