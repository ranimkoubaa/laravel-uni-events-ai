@extends('layouts.admin')

@section('title', 'Salles - Administration IIT Events')
@section('page_title', 'Salles')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Salles</h2>
            <p>{{ $salles->total() }} salles sur le campus IIT.</p>
        </div>
        <a href="{{ route('admin.salles.create') }}" class="primary-btn">
            <i class="fa fa-plus"></i> Nouvelle salle
        </a>
    </div>

    <div class="admin-card">
        @if ($salles->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-door-open"></i>
                <p>Aucune salle enregistrée.</p>
                <a href="{{ route('admin.salles.create') }}" class="primary-btn" style="margin-top:10px;">
                    Ajouter une salle
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Salle</th>
                            <th>Bâtiment</th>
                            <th>Capacité</th>
                            <th>Événements</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($salles as $salle)
                            <tr>
                                <td><strong>{{ $salle->nom }}</strong></td>
                                <td>{{ $salle->batiment ?: '—' }}</td>
                                <td>{{ $salle->capacite }} places</td>
                                <td>{{ $salle->events_count }}</td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        <a href="{{ route('admin.salles.edit', $salle) }}" class="admin-icon-btn" title="Modifier">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.salles.destroy', $salle) }}" method="POST"
                                            data-confirm="Supprimer la salle « {{ $salle->nom }} » ? Les événements associés seront détachés.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-icon-btn danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="iit-pagination">{{ $salles->links() }}</div>
        @endif
    </div>
@endsection
