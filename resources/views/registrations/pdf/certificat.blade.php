<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Certificat {{ $certificat->numero }}</title>
    <style>
        @page {
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: "DejaVu Sans", sans-serif;
            color: #182a46;
            background: #ffffff;
        }

        .sheet {
            width: 100%;
            height: 100%;
            padding: 16mm 20mm;
            border: 3px solid #dbe8f8;
            text-align: center;
        }

        .inner {
            height: 100%;
            border: 1px solid #dae5f2;
            padding: 14mm 16mm;
        }

        .logo {
            width: auto;
            height: 20mm;
        }

        .brand {
            margin-top: 3mm;
            font-size: 17pt;
            font-weight: bold;
            letter-spacing: 3px;
            color: #1e4b9a;
            text-transform: uppercase;
        }

        .brand small {
            display: block;
            margin-top: 2mm;
            font-size: 8pt;
            letter-spacing: 2px;
            text-transform: none;
            color: #6f8098;
            font-weight: normal;
        }

        .subtitle {
            margin-top: 10mm;
            font-size: 8pt;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #6f8098;
        }

        h1 {
            margin: 4mm 0 2mm;
            font-size: 27pt;
            line-height: 1.2;
            color: #182a46;
        }

        .intro {
            font-size: 10pt;
            color: #4a5c74;
            margin: 8mm 0 3mm;
        }

        .name {
            font-size: 24pt;
            font-weight: bold;
            color: #1e4b9a;
            margin: 0 0 5mm;
            padding-bottom: 4mm;
            border-bottom: 1px solid #dce6f4;
        }

        .text {
            font-size: 10.5pt;
            line-height: 1.8;
            color: #32455e;
            margin: 0 auto;
            max-width: 190mm;
        }

        .text strong {
            color: #182a46;
        }

        .footer {
            margin-top: 12mm;
            width: 100%;
        }

        .footer td {
            width: 50%;
            font-size: 8.5pt;
            color: #4a5c74;
            vertical-align: bottom;
        }

        .footer .left {
            text-align: left;
            padding-right: 10mm;
        }

        .footer .right {
            text-align: right;
            padding-left: 10mm;
        }

        .sign {
            margin-top: 12mm;
            border-top: 1px solid #b7c8de;
            padding-top: 2mm;
            display: inline-block;
            color: #182a46;
            font-weight: bold;
        }

        .mention {
            margin-top: 4mm;
            font-size: 7pt;
            letter-spacing: 1px;
            color: #6f8098;
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <div class="sheet">
        <div class="inner">
            <img class="logo"
                src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('assets/img/logo-iit.png'))) }}"
                alt="Institut International de Technologie de Sfax">
            <div class="brand">
                IIT Events
                <small>Institut International de Technologie de Sfax</small>
            </div>

            <div class="subtitle">Certificat officiel</div>
            <h1>Certificat de participation</h1>

            <p class="intro">Ce certificat est décerné à</p>
            <div class="name">{{ $registration->full_name }}</div>

            <p class="text">
                pour sa participation à l'événement
                <strong>{{ $registration->event?->title ?? '—' }}</strong>,
                organisé le <strong>{{ $registration->event?->date_label ?? '—' }}</strong>
                @if ($registration->event?->salle?->nom)
                    , à la salle <strong>{{ $registration->event->salle->nom }}</strong>
                @endif.
            </p>

            <table class="footer">
                <tr>
                    <td class="left">
                        <strong>Numéro du certificat</strong><br>
                        {{ $certificat->numero }}<br>
                        Délivré le {{ $certificat->date_generation?->format('d/m/Y') ?? now()->format('d/m/Y') }}
                    </td>
                    <td class="right">
                        <span class="sign">La direction de l'IIT</span><br>
                        <span class="mention">Signature et cachet</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>

</html>
