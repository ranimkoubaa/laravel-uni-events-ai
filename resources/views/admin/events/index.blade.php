@extends('layouts.admin')

@section('title', 'Événements - Administration IIT Events')
@section('page_title', 'Événements')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Événements</h2>
            <p>{{ $events->total() }} événements.</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="primary-btn">
            <i class="fa fa-plus"></i> Nouvel événement
        </a>
    </div>

    <div class="admin-card">
        <form action="{{ route('admin.events.index') }}" method="GET" class="admin-toolbar" style="margin-bottom:20px;">
            <div class="form-group">
                <label for="q" class="iit-small">Rechercher</label>
                <input type="text" id="q" name="q" class="form-control"
                    value="{{ request('q') }}" placeholder="Titre ou lieu...">
            </div>

            <div class="form-group">
                <label for="status" class="iit-small">Statut</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Tous les statuts</option>
                    @foreach (\App\Models\Event::STATUSES as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="primary-btn"><i class="fa fa-search"></i> Filtrer</button>

            @if (request()->filled('q') || request()->filled('status'))
                <a href="{{ route('admin.events.index') }}" class="iit-btn-outline">Réinitialiser</a>
            @endif
        </form>

        @if ($events->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-calendar-o"></i>
                <p>Aucun événement trouvé.</p>
                <a href="{{ route('admin.events.create') }}" class="primary-btn" style="margin-top:10px;">
                    Créer un événement
                </a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Événement</th>
                            <th>Catégorie</th>
                            <th>Date</th>
                            <th>Lieu</th>
                            <th>Inscrits</th>
                            <th>Statut</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center" style="gap:10px;">
                                        <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="thumb">
                                        <div>
                                            <strong>{{ $event->title }}</strong>
                                            @if ($event->is_featured)
                                                <span class="iit-small" style="color:#b3261e;">
                                                    <i class="fa fa-star"></i> À la une
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $event->category?->name ?? '—' }}</td>
                                <td>{{ $event->date_label }}</td>
                                <td>{{ $event->location }}</td>
                                <td>{{ $event->registrations_count }}</td>
                                <td>
                                    <span class="admin-badge" style="background: {{ $event->status_color }};">
                                        {{ $event->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        <a href="{{ route('admin.events.show', $event) }}" class="admin-icon-btn" title="Détail">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.events.edit', $event) }}" class="admin-icon-btn" title="Modifier">
                                            <i class="fa fa-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                            data-confirm="Supprimer définitivement l'événement « {{ $event->title }} » ?">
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

            <div class="iit-pagination">
                {{ $events->links() }}
            </div>
        @endif
    </div>
@endsection
