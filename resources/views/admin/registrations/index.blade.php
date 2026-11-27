@extends('layouts.admin')

@section('title', 'Inscriptions - Administration IIT Events')
@section('page_title', 'Inscriptions')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Inscriptions</h2>
            <p>{{ $registrations->total() }} inscriptions.</p>
        </div>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-icon"><i class="fa fa-ticket"></i></div>
            <div><strong>{{ $counts['all'] }}</strong><span>Total</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#b7791f;"><i class="fa fa-hourglass-half"></i></div>
            <div><strong>{{ $counts['pending'] }}</strong><span>En attente</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#1b7f72;"><i class="fa fa-check"></i></div>
            <div><strong>{{ $counts['confirmed'] }}</strong><span>Confirmées</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#b3261e;"><i class="fa fa-times"></i></div>
            <div><strong>{{ $counts['cancelled'] }}</strong><span>Annulées</span></div>
        </div>
    </div>

    <div class="admin-card">
        <form action="{{ route('admin.registrations.index') }}" method="GET" class="admin-toolbar" style="margin-bottom:20px;">
            <div class="form-group">
                <label for="q" class="iit-small">Rechercher</label>
                <input type="text" id="q" name="q" class="form-control"
                    value="{{ request('q') }}" placeholder="Référence, nom, e-mail...">
            </div>

            <div class="form-group">
                <label for="event" class="iit-small">Événement</label>
                <select name="event" id="event" class="form-control">
                    <option value="">Tous les événements</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" {{ (string) request('event') === (string) $event->id ? 'selected' : '' }}>
                            {{ $event->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="status" class="iit-small">Statut</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Tous les statuts</option>
                    @foreach (\App\Models\Registration::STATUSES as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="primary-btn"><i class="fa fa-search"></i> Filtrer</button>

            @if (request()->filled('q') || request()->filled('event') || request()->filled('status'))
                <a href="{{ route('admin.registrations.index') }}" class="iit-btn-outline">Réinitialiser</a>
            @endif
        </form>

        @if ($registrations->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-ticket"></i>
                <p>Aucune inscription trouvée.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Référence</th>
                            <th>Participant</th>
                            <th>Événement</th>
                            <th>Formule</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Entrée</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $registration)
                            <tr>
                                <td><strong>{{ $registration->reference }}</strong></td>
                                <td>
                                    {{ $registration->full_name }}
                                    <div class="iit-small iit-muted">{{ $registration->email }}</div>
                                </td>
                                <td>{{ $registration->event?->title ?? '—' }}</td>
                                <td>{{ $registration->ticketType?->name ?? '—' }}</td>
                                <td>{{ number_format((float) $registration->amount, 2, ',', ' ') }} DT</td>
                                <td>
                                    <span class="admin-badge" style="background: {{ $registration->status_color }};">
                                        {{ $registration->status_label }}
                                    </span>
                                    <div class="iit-small iit-muted">{{ $registration->payment_label }}</div>
                                </td>
                                <td>
                                    @if ($registration->checked_in_at)
                                        <span class="admin-badge" style="background:#1b7f72;">Validée</span>
                                    @else
                                        <span class="admin-badge" style="background:#adb5bd;">—</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        <a href="{{ route('admin.registrations.show', $registration) }}" class="admin-icon-btn" title="Détail">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.registrations.destroy', $registration) }}" method="POST"
                                            data-confirm="Supprimer l'inscription {{ $registration->reference }} ?">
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

            <div class="iit-pagination">{{ $registrations->links() }}</div>
        @endif
    </div>
@endsection
