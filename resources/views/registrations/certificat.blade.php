<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Certificat {{ $certificat->numero }} - {{ $registration->full_name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/iit.css') }}" rel="stylesheet">
    <style>
        body {
            background: #f5f8fc;
            padding: 36px 16px;
        }

        @media print {
            @page {
                size: A4 landscape;
                margin: 8mm;
            }

            .certificat-sheet {
                width: 100%;
                max-width: none;
            }
        }
    </style>
</head>

<body>
    <div class="print-toolbar">
        <a href="{{ route('registrations.certificat.pdf', $registration) }}" class="primary-btn">
            <i class="fa fa-file-pdf-o"></i> Télécharger le PDF
        </a>
        <button type="button" class="iit-btn-outline" onclick="window.print()">
            <i class="fa fa-print"></i> Imprimer
        </button>
        <a href="{{ route('registrations.show', $registration) }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="certificat-sheet">
        <img src="{{ asset('assets/img/logo-iit.png') }}" alt="Institut International de Technologie de Sfax" class="cert-logo">

        <div class="cert-brand">IIT Events</div>
        <div class="cert-subtitle">Institut International de Technologie de Sfax</div>

        <h2>Certificat de participation</h2>
        <div class="cert-rule"></div>

        <p class="cert-text" style="margin-top:26px;">Ce certificat est décerné à</p>
        <div class="cert-name">{{ $registration->full_name }}</div>

        <p class="cert-text">
            pour sa participation à l'événement
            <strong>{{ $registration->event?->title ?? '—' }}</strong>,
            organisé le <strong>{{ $registration->event?->date_label ?? '—' }}</strong>
            @if ($registration->event?->salle?->nom)
                , à la salle <strong>{{ $registration->event->salle->nom }}</strong>
            @endif.
        </p>

        <div class="cert-footer">
            <div>
                <strong>Numéro du certificat</strong>
                {{ $certificat->numero }}<br>
                Délivré le {{ $certificat->date_generation?->format('d/m/Y') ?? now()->format('d/m/Y') }}
            </div>

            <div class="cert-sign">
                <span>La direction de l'IIT</span>
            </div>
        </div>
    </div>
</body>

</html>
