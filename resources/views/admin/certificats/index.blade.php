@extends('layouts.admin')

@section('title', 'Certificats - Administration IIT Events')
@section('page_title', 'Certificats')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Certificats de participation</h2>
            <p>Créés après confirmation de la présence des participants.</p>
        </div>
        <a href="{{ route('admin.registrations.index', ['status' => 'confirmed']) }}" class="primary-btn">
            <i class="fa fa-ticket"></i> Inscriptions confirmées
        </a>
    </div>

    <div class="admin-stat-grid">
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#a8561b;"><i class="fa fa-certificate"></i></div>
            <div><strong>{{ $stats['total'] }}</strong><span>Certificats créés</span></div>
        </div>
        <div class="admin-stat">
            <div class="admin-stat-icon" style="background:#1b7f72;"><i class="fa fa-check"></i></div>
            <div><strong>{{ $stats['eligible'] }}</strong><span>Présences confirmées</span></div>
        </div>
    </div>

    <div class="admin-card">
        <form action="{{ route('admin.certificats.index') }}" method="GET" class="admin-toolbar" style="margin-bottom:20px;">
            <div class="form-group">
                <label for="q" class="iit-small">Rechercher</label>
                <input type="text" id="q" name="q" class="form-control"
                    value="{{ request('q') }}" placeholder="Titre ou participant...">
            </div>

            <button type="submit" class="primary-btn"><i class="fa fa-search"></i> Filtrer</button>

            @if (request()->filled('q'))
                <a href="{{ route('admin.certificats.index') }}" class="iit-btn-outline">Réinitialiser</a>
            @endif
        </form>

        @if ($certificats->isEmpty())
            <div class="admin-empty">
                <i class="fa fa-certificate"></i>
                <p>Aucun certificat créé.</p>
                <p class="iit-small iit-muted">
                    Créez le certificat depuis l'inscription confirmée.
                </p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Numéro</th>
                            <th>Participant</th>
                            <th>Événement</th>
                            <th>Créé le</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($certificats as $certificat)
                            <tr>
                                <td><strong>{{ $certificat->numero }}</strong></td>
                                <td>
                                    {{ $certificat->registration?->full_name ?? '—' }}
                                    <div class="iit-small iit-muted">
                                        {{ $certificat->registration?->reference ?? '—' }}
                                    </div>
                                </td>
                                <td>{{ $certificat->registration?->event?->title ?? '—' }}</td>
                                <td>{{ $certificat->date_generation?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td>
                                    <div class="admin-actions justify-content-end">
                                        @if ($certificat->registration)
                                            <a href="{{ route('registrations.certificat', $certificat->registration) }}"
                                                target="_blank" rel="noopener" class="admin-icon-btn" title="Aperçu du certificat">
                                                <i class="fa fa-print"></i>
                                            </a>
                                            <a href="{{ route('registrations.certificat.pdf', $certificat->registration) }}"
                                                class="admin-icon-btn" title="Télécharger le PDF">
                                                <i class="fa fa-file-pdf-o"></i>
                                            </a>
                                            <a href="{{ route('admin.registrations.show', $certificat->registration) }}"
                                                class="admin-icon-btn" title="Voir l'inscription">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('admin.certificats.destroy', $certificat) }}" method="POST"
                                            data-confirm="Supprimer le certificat {{ $certificat->numero }} ?">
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

            <div class="iit-pagination">{{ $certificats->links() }}</div>
        @endif
    </div>
@endsection
