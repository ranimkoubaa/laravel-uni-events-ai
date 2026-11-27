<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketTypeRequest;
use App\Models\TicketType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketTypeController extends Controller
{
    /**
     * Liste des formules.
     */
    public function index(): View
    {
        $tickets = TicketType::withCount('registrations')->orderBy('sort_order')->paginate(15);

        return view('admin.tickets.index', compact('tickets'));
    }

    /**
     * Nouvelle formule.
     */
    public function create(): View
    {
        return view('admin.tickets.create', [
            'ticket' => new TicketType(['is_active' => true, 'max_people' => 1, 'sort_order' => 0]),
        ]);
    }

    /**
     * Crée une formule.
     */
    public function store(TicketTypeRequest $request): RedirectResponse
    {
        TicketType::create($request->validated());

        return to_route('admin.tickets.index')->with('success', 'Formule créée.');
    }

    /**
     * Modifie une formule.
     */
    public function edit(TicketType $ticket): View
    {
        return view('admin.tickets.edit', compact('ticket'));
    }

    /**
     * Enregistre la formule.
     */
    public function update(TicketTypeRequest $request, TicketType $ticket): RedirectResponse
    {
        $ticket->update($request->validated());

        return to_route('admin.tickets.index')->with('success', 'Formule mise à jour.');
    }

    /**
     * Supprime une formule.
     */
    public function destroy(TicketType $ticket): RedirectResponse
    {
        $ticket->delete();

        return to_route('admin.tickets.index')->with('success', 'Formule supprimée.');
    }
}
