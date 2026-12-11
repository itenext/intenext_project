@php
$name = mb_strtoupper($c->student_name);
$len = mb_strlen($name);
$nsize = $len
<= 16 ? 54 : ($len <=22 ? 46 : ($len <=30 ? 38 : 32));
    $ntop=round(276.3 - 0.8375 * $nsize, 1);

    // gold seal (SVG)
    $scallop=[];
    for ($i=0; $i < 56; $i++) {
    $r=$i % 2===0 ? 56 : 51; $a=M_PI * $i / 28;
    $scallop[]=round(60 + $r * cos($a), 2) . ',' . round(60 + $r * sin($a), 2);
    }
    $star=[];
    for ($i=0; $i < 10; $i++) {
    $r=$i % 2===0 ? 26 : 11; $a=-M_PI / 2 + M_PI * $i / 5;
    $star[]=round(60 + $r * cos($a), 2) . ',' . round(60 + $r * sin($a), 2);
    }
    $sealSvg='<svg xmlns="http://www.w3.org/2000/svg" width="120" height="155" viewBox="0 0 120 155">'
    . '<polygon points="34,98 62,98 46,152 40,138 28,148" fill="#C98F2F"/>'
    . '<polygon points="58,98 86,98 92,148 80,138 74,152" fill="#E0B04F"/>'
    . '<polygon points="' . implode(' ', $scallop) . '" fill=" #D9A43E" />'
. '
<circle cx="60" cy="60" r="42" fill="none" stroke="#F6E3A6" stroke-width="2" />'
. '
<polygon points="' . implode(' ', $star) . '" fill="#F6E3A6" /></svg>';
$seal = 'data:image/svg+xml;base64,' . base64_encode($sealSvg);
@endphp
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Certificate {{ $c->certificate_no }}</title>
    <style>
        @page {
            margin: 0;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Helvetica, Arial, sans-serif;
            color: #111111;
        }

        .page {
            position: relative;
            width: 841pt;
            height: 594pt;
            overflow: hidden;
            background: #ffffff;
        }

        .abs {
            position: absolute;
        }

        .navy {
            background: #1F3744;
        }

        .gold {
            background: #BF8630;
        }

        .center {
            position: absolute;
            left: 0;
            width: 841pt;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="page">

        {{-- border, blocks, strips --}}
        <div class="abs" style="left:25.3pt; top:39.5pt; width:780pt; height:512pt; border:1.6pt solid #BF8630;"></div>
        <div class="abs navy" style="left:421pt; top:15.8pt; width:415.8pt; height:47.4pt;"></div>
        <div class="abs navy" style="left:788.4pt; top:15.8pt; width:48.4pt; height:391pt;"></div>
        <div class="abs navy" style="left:5.3pt; top:187.9pt; width:48.4pt; height:391pt;"></div>
        <div class="abs navy" style="left:5.3pt; top:531.6pt; width:415.8pt; height:47.4pt;"></div>
        <div class="abs gold" style="left:527.4pt; top:75.8pt; width:246.3pt; height:11.6pt;"></div>
        <div class="abs gold" style="left:762.1pt; top:75.8pt; width:11.6pt; height:157.4pt;"></div>
        <div class="abs gold" style="left:68.4pt; top:340.5pt; width:11.6pt; height:176.8pt;"></div>
        <div class="abs gold" style="left:68.4pt; top:505.8pt; width:249.5pt; height:11.6pt;"></div>

        {{-- logo --}}
        <img class="abs" src="{{ $logo }}" style="left:48.4pt; top:55.8pt; width:79pt;">
        @if(config('certificate.show_iso'))
        <div class="abs" style="left:48.4pt; top:141pt; font-size:9pt; font-weight:bold;">{{ config('certificate.iso_text') }}</div>
        @endif

        {{-- titles --}}
        <div class="center" style="top:116pt; font-size:68pt; line-height:68pt;">CERTIFICATE</div>
        <div class="center" style="top:191pt; font-size:34pt; line-height:34pt;">OF COMPLETION</div>
        <div class="center" style="top:{{ $ntop }}pt; font-family:'Times-Roman', serif; font-weight:bold; color:#BF8630; font-size:{{ $nsize }}pt; line-height:{{ $nsize }}pt;">{{ $name }}</div>

        {{-- paragraph --}}
        <div class="abs" style="left:151pt; top:288pt; width:540pt; text-align:center; font-size:15.5pt; line-height:21pt;">
            This is to certify that <b>{{ $name }}</b> has successfully completed the online certification program
            <b>{{ $c->course_title }}</b> offered by {{ config('certificate.company') }} and has passed the final assessment.
        </div>

        {{-- seal, QR, id --}}
        <img class="abs" src="{{ $seal }}" style="left:94pt; top:400pt; width:90pt; height:116pt;">
        <img class="abs" src="{{ $qr }}" style="left:247.4pt; top:408pt; width:66pt; height:66pt;">
        <div class="abs" style="left:150pt; top:482pt; width:260pt; text-align:center; font-size:8.5pt; color:#444444;">Certificate ID: {{ $c->certificate_no }}</div>
        <div class="abs" style="left:150pt; top:494pt; width:260pt; text-align:center; font-size:8.5pt; color:#444444;">Verify: {{ $verifyUrl }}</div>

        {{-- date --}}
        <div class="abs" style="left:290pt; top:420pt; width:250pt; text-align:center; font-size:18pt; line-height:18pt;">Date of Issue</div>
        <div class="abs" style="left:290pt; top:442pt; width:250pt; text-align:center; font-size:19pt; line-height:19pt; color:#BF8630;">{{ $c->issued_on->format('d F Y') }}</div>

        {{-- signer --}}
        <div class="abs" style="left:530pt; top:421pt; width:230pt; text-align:center; font-family:'Times-Roman', serif; font-weight:bold; font-size:17pt; line-height:17pt;">{{ config('certificate.signer_name') }}</div>
        @if(config('certificate.signer_title'))
        <div class="abs" style="left:530pt; top:447pt; width:230pt; text-align:center; font-family:'Times-Roman', serif; font-size:13pt; line-height:13pt; text-transform:uppercase;">{{ config('certificate.signer_title') }}</div>
        @endif
        <div class="abs" style="left:530pt; top:467pt; width:230pt; text-align:center; font-family:'Times-Roman', serif; font-size:11.5pt; line-height:11.5pt; text-transform:uppercase;">{{ config('certificate.company') }}</div>

    </div>
</body>

</html>