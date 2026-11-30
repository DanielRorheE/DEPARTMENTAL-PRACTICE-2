<?php

namespace App\Http\Controllers;

use App\Services\ExcelExportService;
use App\Services\EquipmentReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly EquipmentReportService $reportService,
        private readonly ExcelExportService $excelService
    ) {
        //
    }

    /**
     * Build the report from saved records only. The same filtered collection
     * is handed to the view so the exports cannot drift from what is shown.
     */
    public function index(Request $request): View
    {
        $filters = $this->reportService->filtersFrom($request);
        $equipment = $this->reportService->query($filters, auth()->id())->get();

        return view('reports.index', [
            'filters' => $filters,
            'equipment' => $equipment,
            'grouped' => $filters['report'] === 'category'
                ? $this->reportService->groupByCategory($equipment)
                : collect(),
            'title' => $this->reportService->title($filters),
            'headers' => $this->reportService->headers($filters),
            'summary' => $this->reportService->summary(auth()->id()),
        ]);
    }

    /** Download the current filtered report as a PDF. */
    public function pdf(Request $request)
    {
        $filters = $this->reportService->filtersFrom($request);
        $equipment = $this->reportService->query($filters, auth()->id())->get();

        $pdf = Pdf::loadView('reports.pdf', [
            'title' => $this->reportService->title($filters),
            'filters' => $this->reportService->filterSummary($filters),
            'headers' => $this->reportService->headers($filters),
            'rows' => $this->reportService->rows($equipment, $filters),
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($this->filename($filters, 'pdf'));
    }

    /** Download the same filtered rows as a real .xlsx workbook. */
    public function excel(Request $request)
    {
        $filters = $this->reportService->filtersFrom($request);
        $equipment = $this->reportService->query($filters, auth()->id())->get();

        return $this->excelService->download(
            $this->filename($filters, 'xlsx'),
            $this->reportService->title($filters),
            $this->reportService->headers($filters),
            $this->reportService->rows($equipment, $filters),
            $this->reportService->filterSummary($filters)
        );
    }

    /**
     * @param  array{report: string, category: string, availability: string}  $filters
     */
    private function filename(array $filters, string $extension): string
    {
        return 'pickleball-'.$filters['report'].'-report-'.now()->format('Ymd-His').'.'.$extension;
    }
}
