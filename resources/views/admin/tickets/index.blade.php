@extends('layouts.admin')

@section('title', 'Formules d\'inscription - Administration IIT Events')
@section('page_title', 'Formules d\'inscription')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Formules d'inscription</h2>
            <p>{{ $tickets->total() }} formules proposées.</p>
        </div>
        <a href="{{ route('admin.tickets.create') }}" class="primary-btn">
            <i class="fa fa-plus"></i> Nouvelle formule
        </a>
    </div>

    <div class="admin-card">
        @if ($tickets->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-tags"></i>
                <p>Aucune formule enregistrée.</p>
                <a href="{{ route('admin.tickets.create') }}" class="primary-btn" style="margin-top:10px;">
                    Créer une formule
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Formule</th>
                            <th>Prix</th>
                            <th>Participants max.</th>
                            <th>Inscriptions</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tickets as $ticket)
                            <tr>
                                <td>
                                    <strong>{{ $ticket->name }}</strong>
                                    @if ($ticket->is_featured)
                                        <span class="iit-small" style="color:#b3261e;">
                                            <i class="fa fa-star"></i> Mise en avant
                                        </span>
                                    @endif
                                    <div class="iit-small iit-muted">{{ $ticket->description ?: '—' }}</div>
                                </td>
                                <td>{{ $ticket->formatted_price }}</td>
                                <td>{{ $ticket->max_people }}</td>
                                <td>{{ $ticket->registrations_count }}</td>
                                <td>
                                    @if ($ticket->is_active)
                                        <span class="admin-badge" style="background:#1b7f72;">Active</span>
                                    @else
                                        <span class="admin-badge" style="background:#adb5bd;">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        <a href="{{ route('admin.tickets.edit', $ticket) }}" class="admin-icon-btn" title="Modifier">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST"
                                            data-confirm="Supprimer la formule « {{ $ticket->name }} » ?">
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

            <div class="iit-pagination">{{ $tickets->links() }}</div>
        @endif
    </div>
@endsection
