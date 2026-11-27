<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SalleRequest;
use App\Models\Salle;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SalleController extends Controller
{
    /**
     * Liste des salles.
     */
    public function index(): View
    {
        $salles = Salle::withCount('events')->orderBy('nom')->paginate(15);

        return view('admin.salles.index', compact('salles'));
    }

    /**
     * Nouvelle salle.
     */
    public function create(): View
    {
        return view('admin.salles.create', ['salle' => new Salle(['capacite' => 50])]);
    }

    /**
     * Crée une salle.
     */
    public function store(SalleRequest $request): RedirectResponse
    {
        Salle::create($request->validated());

        return to_route('admin.salles.index')->with('success', 'Salle créée.');
    }

    /**
     * Modifie une salle.
     */
    public function edit(Salle $salle): View
    {
        return view('admin.salles.edit', compact('salle'));
    }

    /**
     * Enregistre la salle.
     */
    public function update(SalleRequest $request, Salle $salle): RedirectResponse
    {
        $salle->update($request->validated());

        return to_route('admin.salles.index')->with('success', 'Salle mise à jour.');
    }

    /**
     * Supprime une salle.
     */
    public function destroy(Salle $salle): RedirectResponse
    {
        $salle->delete();

        return to_route('admin.salles.index')->with('success', 'Salle supprimée.');
    }
}
