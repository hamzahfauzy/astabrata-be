<?php

namespace App\Modules\Document;

use Dompdf\Dompdf;
use Dompdf\Options;

final class PdfGenerator
{
    public function generate(
        string $html,
        array $config
    ): string {
        $options = new Options();

        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);

        $paper = $config['paper'] ?? [];

        $dompdf->loadHtml($html, 'UTF-8');

        $dompdf->setPaper(
            $paper['size'] ?? 'A4',
            $paper['orientation'] ?? 'portrait'
        );

        $dompdf->render();

        return $dompdf->output();
    }
}