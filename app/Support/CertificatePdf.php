<?php

namespace App\Support;

use App\Models\Certificate;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificatePdf
{
    public static function verifyUrl(Certificate $c): string
    {
        return route('certificates.verify', ['number' => $c->certificate_no]);
    }

    public static function qrDataUri(string $url): string
    {
        $writer = new Writer(new ImageRenderer(new RendererStyle(300, 1), new SvgImageBackEnd()));
        return 'data:image/svg+xml;base64,' . base64_encode($writer->writeString($url));
    }

    public static function make(Certificate $c)
    {
        $url = self::verifyUrl($c);

        return Pdf::loadView('certificates.pdf', [
            'c'         => $c,
            'qr'        => self::qrDataUri($url),
            'verifyUrl' => preg_replace('#^https?://#', '', $url),
            'logo'      => public_path('images/certificate/logo.png'),
        ])->setPaper('a4', 'landscape');
    }
}
