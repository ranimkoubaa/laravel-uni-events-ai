<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Badge {{ $registration->reference }}</title>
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

        .badge {
            width: 100%;
            height: 100%;
            border: 4px solid #dbe8f8;
            padding: 7mm 8mm;
            text-align: center;
        }

        .brand-table {
            width: 100%;
        }

        .brand-table td {
            vertical-align: middle;
        }

        .logo {
            width: auto;
            height: 13mm;
        }

        .brand {
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 2px;
            color: #1e4b9a;
            text-transform: uppercase;
            text-align: left;
            padding-left: 4mm;
        }

        .brand small {
            display: block;
            margin-top: 2px;
            font-size: 7pt;
            letter-spacing: 3px;
            color: #6f8098;
            font-weight: normal;
        }

        .divider {
            height: 1px;
            background: #dce6f4;
            margin: 5mm 0 4mm;
        }

        .role {
            font-size: 7.5pt;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #6f8098;
        }

        .name {
            margin: 3mm 0 2mm;
            font-size: 20pt;
            line-height: 1.2;
            font-weight: bold;
            color: #182a46;
        }

        .event {
            font-size: 11pt;
            font-weight: bold;
            color: #1e4b9a;
            margin-bottom: 2mm;
        }

        .meta {
            font-size: 8pt;
            color: #4a5c74;
            line-height: 1.7;
            margin-bottom: 4mm;
        }

        .qr {
            display: inline-block;
            border: 1px solid #dce6f4;
            padding: 3mm;
            background: #ffffff;
        }

        .qr img {
            width: 34mm;
            height: 34mm;
            display: block;
        }

        .code {
            margin-top: 2mm;
            font-size: 7pt;
            letter-spacing: 1px;
            color: #6f8098;
        }

        .footer {
            margin-top: 4mm;
            border-top: 1px solid #dce6f4;
            padding-top: 2mm;
            font-size: 6.5pt;
            color: #6f8098;
            letter-spacing: .5px;
        }
    </style>
</head>

<body>
    <div class="badge">
        <table class="brand-table">
            <tr>
                <td style="width:28mm;">
                    <img class="logo"
                        src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('assets/img/logo-iit.png'))) }}"
                        alt="Institut International de Technologie de Sfax">
                </td>
                <td class="brand">
                    IIT Events
                    <small>Institut International de Technologie de Sfax</small>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="role">Badge participant</div>
        <div class="name">{{ $registration->full_name }}</div>
        <div class="event">{{ $registration->event?->title ?? 'Événement IIT' }}</div>

        <div class="meta">
            {{ $registration->event?->date_label ?? '—' }}<br>
            {{ $registration->event?->salle?->nom ?? $registration->event?->location ?? 'IIT Sfax' }}
            @if ($registration->ticketType)
                <br>{{ $registration->ticketType->name }}
            @endif
        </div>

        <div class="qr">
            <img src="{{ $qrCode }}" alt="QR code du badge">
        </div>
        <div class="code">{{ $badge->qr_code }}</div>

        <div class="footer">
            Référence : {{ $registration->reference }} — {{ $registration->email }}
        </div>
    </div>
</body>

</html>
