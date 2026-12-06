<?php

/**
 * Génère le compte rendu PDF du projet IIT Events.
 *
 * Usage : php docs/generate-pdf.php
 */

require __DIR__.'/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$root = dirname(__DIR__);
$htmlFile = __DIR__.'/compte-rendu.html';
$pdfFile = __DIR__.'/compte-rendu-ranim-koubaa.pdf';

if (! is_file($htmlFile)) {
    fwrite(STDERR, "Fichier HTML introuvable : {$htmlFile}\n");
    exit(1);
}

$options = new Options;
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isRemoteEnabled', false);
$options->set('isHtml5ParserEnabled', true);
$options->set('isFontSubsettingEnabled', true);
$options->set('chroot', $root);

$dompdf = new Dompdf($options);

$html = file_get_contents($htmlFile);

// Les images sont embarquées en base64 pour éviter toute dépendance au chemin
// des fichiers lors de la génération du PDF.
$html = preg_replace_callback(
    '/embed:([^"\'\s>]+)/',
    function (array $matches) use ($root): string {
        $relative = str_replace('/', DIRECTORY_SEPARATOR, $matches[1]);
        $file = $root.DIRECTORY_SEPARATOR.$relative;

        if (! is_file($file)) {
            fwrite(STDERR, "Image introuvable : {$file}\n");

            return '';
        }

        $mime = str_ends_with(strtolower($file), '.jpg') || str_ends_with(strtolower($file), '.jpeg')
            ? 'image/jpeg'
            : 'image/png';

        return 'data:'.$mime.';base64,'.base64_encode(file_get_contents($file));
    },
    $html,
);

$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$canvas = $dompdf->getCanvas();
$fontMetrics = $dompdf->getFontMetrics();
$font = $fontMetrics->getFont('DejaVu Sans', 'normal');
$bold = $fontMetrics->getFont('DejaVu Sans', 'bold');

$canvas->page_script(function (
    int $pageNumber,
    int $pageCount,
    $pdf,
    $fontMetrics
) use ($font, $bold): void {
    // La couverture reste vierge de tout en-tête ou pied de page.
    if ($pageNumber === 1) {
        return;
    }

    $pdf->text(45, 27, 'IIT Events — Compte rendu de projet', $bold, 7.8, [0.28, 0.35, 0.43]);
    $pdf->text(438, 27, 'Ranim Koubaa — 2ème GLNT', $font, 7.8, [0.38, 0.45, 0.52]);
    $pdf->line(45, 35, 550, 35, [0.76, 0.84, 0.92], 0.6);

    $pdf->text(45, 822, 'Institut International de Technologie — Sfax', $font, 7.2, [0.45, 0.51, 0.58]);
    $pdf->text(505, 822, $pageNumber.' / '.$pageCount, $font, 7.2, [0.45, 0.51, 0.58]);
});

$output = $dompdf->output();
file_put_contents($pdfFile, $output);

$pages = $dompdf->getCanvas()->get_page_count();

echo 'PDF généré : '.$pdfFile.PHP_EOL;
echo 'Pages : '.$pages.PHP_EOL;
echo 'Taille : '.number_format(strlen($output) / 1024 / 1024, 2, ',', ' ').' Mo'.PHP_EOL;
