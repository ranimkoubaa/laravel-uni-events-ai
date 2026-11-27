<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Badge {{ $registration->reference }} - {{ $registration->full_name }}</title>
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
                size: A6 portrait;
                margin: 6mm;
            }

            .badge-preview {
                width: 100%;
                border: 0;
            }
        }
    </style>
</head>

<body>
    <div class="print-toolbar">
        <a href="{{ route('registrations.badge.pdf', $registration) }}" class="primary-btn">
            <i class="fa fa-file-pdf-o"></i> Télécharger le PDF
        </a>
        <button type="button" class="iit-btn-outline" onclick="window.print()">
            <i class="fa fa-print"></i> Imprimer
        </button>
        <a href="{{ route('registrations.show', $registration) }}" class="iit-btn-outline">
            <i class="fa fa-arrow-left"></i> Retour
        </a>
    </div>

    <div class="badge-preview">
        <div class="badge-preview-head">
            @include('layouts.partials.logo', ['variant' => 'white', 'size' => 'md'])
            <span class="badge-kind">Badge participant</span>
        </div>

        <div class="badge-preview-body">
            <h3>{{ $registration->full_name }}</h3>
            <div class="badge-event-name">{{ $registration->event?->title ?? 'Événement IIT' }}</div>

            <div class="badge-meta">
                <div><i class="fa fa-calendar"></i> {{ $registration->event?->date_label ?? '—' }}</div>
                <div>
                    <i class="fa fa-map-marker"></i>
                    {{ $registration->event?->salle?->nom ?? $registration->event?->location ?? 'IIT Sfax' }}
                </div>
                @if ($registration->ticketType)
                    <div><i class="fa fa-ticket"></i> {{ $registration->ticketType->name }}</div>
                @endif
            </div>

            <div class="badge-qr" id="badge-qr"></div>
            <div class="badge-code">{{ $badge->qr_code }}</div>
        </div>

        <div class="badge-preview-foot">
            Référence {{ $registration->reference }} &middot; {{ $registration->email }}
        </div>
    </div>

    <script src="{{ asset('assets/js/qrcode.min.js') }}"></script>
    <script>
        new QRCode(document.getElementById('badge-qr'), {
            text: @json($badge->qr_code),
            width: 170,
            height: 170,
            colorDark: '#182a46',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    </script>
</body>

</html>
