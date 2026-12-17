<?php

namespace App\Support;

use chillerlan\QRCode\Common\EccLevel;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

/** QR code sebagai SVG inline: ikut tersimpan di halaman sehingga tetap tampil saat offline. */
class Qr
{
    public static function svg(string $teks): string
    {
        $opsi = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'outputBase64' => false,
            'svgAddXmlHeader' => false,
            'eccLevel' => EccLevel::M,
            'quietzoneSize' => 2,
            'drawLightModules' => false,
            'connectPaths' => true,
            'cssClass' => 'qr',
        ]);

        return (new QRCode($opsi))->render($teks);
    }
}
