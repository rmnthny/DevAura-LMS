<?php

namespace App\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

/** Builds the PDF and Excel downloads for Operational Reports and the Audit Trail. */
class LibraryReportExport
{
    public function download(string $type, string $format, array $headings, array $rows, array $summary): Response
    {
        $filename = $type === 'activity' ? 'audit-trail' : $type;
        $title = $type === 'activity' ? 'Audit Trail' : LibraryReports::TYPES[$type].' Report';
        // Exports state Manila once in the header, so column labels drop the suffix.
        $headings = array_map(fn (string $label) => str_replace(' (Manila)', '', $label), $headings);
        $summary = array_combine(
            array_map(fn (string $label) => str_replace(' (Manila)', '', $label), array_keys($summary)),
            array_values($summary),
        );

        if ($format === 'pdf') {
            return $this->pdf($filename, compact('title', 'type', 'headings', 'rows', 'summary'));
        }

        return Excel::download(new LibraryReportWorkbook(LibraryReports::TYPES[$type], $summary, $headings, $rows), $filename.'.xlsx');
    }

    private function pdf(string $filename, array $data): Response
    {
        $pdf = Pdf::loadView('pdf.library-report', $data)
            ->setOption('isFontSubsettingEnabled', true)
            ->setPaper('a4', count($data['headings']) > 4 ? 'landscape' : 'portrait');
        $pdf->render();
        $renderer = $pdf->getDomPDF();
        $canvas = $renderer->getCanvas();
        $canvas->page_text(
            40,
            $canvas->get_height() - 28,
            'UBNHS Library Services  |  Page {PAGE_NUM} of {PAGE_COUNT}',
            $renderer->getFontMetrics()->getFont('DejaVu Sans', 'normal'),
            8,
            [0.28, 0.34, 0.40],
        );

        return $pdf->download($filename.'.pdf');
    }
}
