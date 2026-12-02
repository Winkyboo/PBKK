<?php

namespace App\Services;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use chillerlan\QRCode\Output\QRMarkupSVG;
use chillerlan\QRCode\Common\EccLevel;

class QRCodeService
{
    public function generateSvgDataUri(string $token): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel'        => EccLevel::M,
            'scale'           => 6,
            'outputBase64'    => true,
            'drawLightModules'=> true,
            'svgAddXmlHeader' => false,
            'quietzoneSize'   => 2,
            'cssClass'        => 'tiketin-qr-svg',
        ]);

        return (new QRCode($options))->render($token);
    }

    public function generateInlineSvg(string $token): string
    {
        $options = new QROptions([
            'outputInterface' => QRMarkupSVG::class,
            'eccLevel'        => EccLevel::M,
            'scale'           => 5,
            'outputBase64'    => false,
            'drawLightModules'=> false,
            'svgAddXmlHeader' => false,
            'quietzoneSize'   => 2,
            'cssClass'        => 'tiketin-qr-svg',
        ]);

        return (new QRCode($options))->render($token);
    }
}
