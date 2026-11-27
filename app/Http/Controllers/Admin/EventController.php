<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Salle;
use App\Models\Speaker;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    use HandlesImageUploads;

    /**
     * Liste des événements.
     */
    public function index(Request $request): View
    {
        $events = Event::with('category')
            ->managedBy($request->user())
            ->withCount(['registrations' => fn ($query) => $query->active()])
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->input('q');
                $query->where(fn ($query) => $query
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    /**
     * Nouvel événement.
     */
    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new Event(['status' => 'published', 'city' => 'Sfax', 'capacity' => 100, 'is_free' => true, 'registration_open' => true]),
            'categories' => Category::orderBy('name')->get(),
            'speakers' => Speaker::orderBy('name')->get(),
            'salles' => Salle::ordered()->get(),
            'organisateurs' => auth()->user()->isAdmin()
                ? User::whereIn('role', ['organisateur', 'administrateur'])->orderBy('name')->get()
                : collect(),
            'superviseurs' => auth()->user()->isAdmin()
                ? User::whereIn('role', ['administrateur'])->orWhere('is_admin', true)->orderBy('name')->get()
                : collect(),
        ]);
    }

    /**
     * Crée un événement.
     */
    public function store(EventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['image'] = $this->saveImage($request->file('image_file'), 'events');
        $data['created_by'] = $request->user()->id;
        $data['is_free'] = (float) $data['price'] === 0.0 || $data['is_free'];

        // L'organisateur crée ses événements.
        if ($request->user()->isOrganizer()) {
            $data['organisateur_id'] = $request->user()->id;
            $data['superviseur_id'] = null;
        } else {
            $data['organisateur_id'] = $data['organisateur_id'] ?? $request->user()->id;
        }

        $event = Event::create($data);

        $event->speakers()->sync($data['speakers'] ?? []);

        return to_route('admin.events.index')
            ->with('success', 'Événement « '.$event->title.' » créé.');
    }

    /**
     * Détail d'un événement.
     */
    public function show(Event $event): View
    {
        $this->abortUnlessManaged($event);

        $event->load([
            'category',
            'salle',
            'organisateur',
            'superviseur',
            'speakers',
            'sessions' => fn ($query) => $query->with('speaker'),
            'registrations' => fn ($query) => $query->with('ticketType')->latest(),
        ]);

        return view('admin.events.show', compact('event'));
    }

    /**
     * Modifie un événement.
     */
    public function edit(Event $event): View
    {
        $this->abortUnlessManaged($event);

        return view('admin.events.edit', [
            'event' => $event,
            'categories' => Category::orderBy('name')->get(),
            'speakers' => Speaker::orderBy('name')->get(),
            'salles' => Salle::ordered()->get(),
            'organisateurs' => auth()->user()->isAdmin()
                ? User::whereIn('role', ['organisateur', 'administrateur'])->orderBy('name')->get()
                : collect(),
            'superviseurs' => auth()->user()->isAdmin()
                ? User::whereIn('role', ['administrateur'])->orWhere('is_admin', true)->orderBy('name')->get()
                : collect(),
        ]);
    }

    /**
     * Enregistre l'événement.
     */
    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $this->abortUnlessManaged($event);

        $data = $request->validated();

        if ($request->boolean('remove_image')) {
            $this->deleteImage($event->image);
            $data['image'] = null;
        } else {
            $data['image'] = $this->saveImage($request->file('image_file'), 'events', $event->image);
        }

        $data['is_free'] = (float) $data['price'] === 0.0 || $data['is_free'];

        if ($request->user()->isOrganizer()) {
            $data['organisateur_id'] = $request->user()->id;
            $data['superviseur_id'] = $event->superviseur_id;
        }

        $event->update($data);
        $event->speakers()->sync($data['speakers'] ?? []);

        return to_route('admin.events.index')
            ->with('success', 'Événement « '.$event->title.' » mis à jour.');
    }

    /**
     * Supprime un événement.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $this->abortUnlessManaged($event);

        $this->deleteImage($event->image);
        $event->delete();

        return to_route('admin.events.index')
            ->with('success', 'Événement supprimé.');
    }

    /**
     * L'organisateur gère ses événements.
     */
    protected function abortUnlessManaged(Event $event): void
    {
        abort_unless($event->isManagedBy(auth()->user()), 403, 'Accès refusé.');
    }
}
