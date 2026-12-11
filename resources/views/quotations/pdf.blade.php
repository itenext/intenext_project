<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Quotation {{ $q->quotation_no }}</title>
    <style>
        @page {
            margin: 36pt 40pt;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10pt;
            color: #202435;
        }

        .navy {
            color: #30385F;
        }

        h1 {
            font-size: 20pt;
            margin: 0;
            letter-spacing: 1pt;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .items th {
            background: #30385F;
            color: #fff;
            text-align: left;
            padding: 7pt;
            font-size: 9pt;
        }

        .items td {
            padding: 7pt;
            border-bottom: 1pt solid #dfe3ee;
            vertical-align: top;
        }

        .right {
            text-align: right;
        }

        .muted {
            color: #697386;
        }

        .box {
            background: #F5F7FB;
            padding: 10pt;
        }
    </style>
</head>

<body>
    <table>
        <tr>
            <td style="width:90pt;"><img src="{{ $logo }}" style="width:80pt;"></td>
            <td class="right">
                <h1 class="navy">QUOTATION</h1>
                <div class="muted" style="margin-top:4pt;">No: <b>{{ $q->quotation_no }}</b></div>
                <div class="muted">Date: {{ ($q->sent_at ?? $q->created_at)->format('d F Y') }}</div>
                @if($q->valid_until)<div class="muted">Valid until: {{ $q->valid_until->format('d F Y') }}</div>@endif
            </td>
        </tr>
    </table>

    <table style="margin-top:18pt;">
        <tr>
            <td style="width:50%; vertical-align:top;" class="box">
                <div class="muted" style="font-size:8.5pt;">FROM</div>
                <b>{{ config('certificate.company') }}</b><br>
                {{ config('intenext.address') }}<br>
                @if(config('intenext.phone')){{ config('intenext.phone') }}<br>@endif
                @if(config('intenext.email')){{ config('intenext.email') }}@endif
            </td>
            <td style="width:2%;"></td>
            <td style="vertical-align:top;" class="box">
                <div class="muted" style="font-size:8.5pt;">TO</div>
                <b>{{ $e->college_name }}</b><br>
                {{ $e->address }}<br>
                Attn: {{ $e->contact_person }}@if($e->designation), {{ $e->designation }}@endif
            </td>
        </tr>
    </table>

    <p style="margin-top:16pt;">
        <b>Subject:</b> {{ $e->topic_name }}@if($e->duration) &ndash; {{ $e->duration }}@endif
        @if($e->students_count) &middot; approx. {{ $e->students_count }} students @endif
    </p>

    <table class="items" style="margin-top:8pt;">
        <thead>
            <tr>
                <th style="width:5%;">#</th>
                <th>Description</th>
                <th class="right" style="width:10%;">Qty</th>
                <th class="right" style="width:20%;">Rate</th>
                <th class="right" style="width:20%;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($q->items as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item['description'] }}</td>
                <td class="right">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                <td class="right">{{ \App\Support\Money::inr($item['rate']) }}</td>
                <td class="right">{{ \App\Support\Money::inr($item['qty'] * $item['rate']) }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4" class="right"><b>Total</b></td>
                <td class="right"><b>{{ \App\Support\Money::inr($q->total) }}</b></td>
            </tr>
        </tbody>
    </table>

    @if($q->notes)
    <p style="margin-top:16pt;"><b>Notes</b><br><span style="white-space:pre-line;">{{ $q->notes }}</span></p>
    @endif

    <table style="margin-top:50pt;">
        <tr>
            <td></td>
            <td class="right" style="width:200pt;">
                <b>{{ config('certificate.signer_name') }}</b><br>
                {{ config('certificate.signer_title') }}<br>
                {{ config('certificate.company') }}
            </td>
        </tr>
    </table>
</body>

</html>