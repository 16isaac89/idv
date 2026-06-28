<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\ExportJob;
use App\Models\Region;
use App\Services\ExportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    /** Display the report as a table on screen rather than downloading. */
    public const PREVIEW_LIMIT = 500;

    /** Above this row count an export is queued instead of streamed. */
    public const QUEUE_THRESHOLD = 1000;

    protected ExportService $exports;

    public function __construct(ExportService $exports)
    {
        $this->exports = $exports;
    }

    /**
     * Landing page listing every available report.
     */
    public function index()
    {
        $reports = ExportService::REPORTS;

        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Render a single report with filters applied.
     */
    public function show(Request $request, string $type)
    {
        abort_unless(isset(ExportService::REPORTS[$type]), 404);

        $filters = $this->filters($request);
        $report = $this->exports->buildReport($type, $request->user(), $filters);

        $rows = array_slice($report->rows, 0, self::PREVIEW_LIMIT);
        $truncated = $report->rowCount() > self::PREVIEW_LIMIT;

        return view('admin.reports.show', [
            'type'      => $type,
            'title'     => $report->title,
            'headings'  => $report->headings,
            'rows'      => $rows,
            'total'     => $report->rowCount(),
            'truncated' => $truncated,
            'filters'   => $filters,
            'regions'   => Region::orderBy('name')->get(['id', 'name']),
            'districts' => District::orderBy('name')->get(['id', 'name', 'region_id']),
            'statuses'  => ['draft', 'synced', 'under_review', 'approved', 'rejected', 'flagged', 'correction_required'],
        ]);
    }

    /**
     * Export a report. Small reports stream immediately; large ones are queued.
     */
    public function export(Request $request, string $type)
    {
        abort_unless(isset(ExportService::REPORTS[$type]), 404);

        $format = in_array($request->get('format'), ['csv', 'xlsx']) ? $request->get('format') : 'csv';
        $filters = $this->filters($request);
        $filters['format'] = $format;

        $report = $this->exports->buildReport($type, $request->user(), $filters);

        if ($report->rowCount() > self::QUEUE_THRESHOLD) {
            $this->exports->queueExport($type, $request->user(), $filters);

            return redirect()
                ->route('admin.reports.downloads')
                ->with('message', 'This report is large and is being generated in the background. It will appear below when ready.');
        }

        $filename = $type . '_' . now()->format('Ymd_His') . '.' . $format;

        return $report->download($filename, $format);
    }

    /**
     * Printable view (used to "Save as PDF" from the browser).
     */
    public function print(Request $request, string $type)
    {
        abort_unless(isset(ExportService::REPORTS[$type]), 404);

        $filters = $this->filters($request);
        $report = $this->exports->buildReport($type, $request->user(), $filters);

        return view('admin.reports.print', [
            'title'    => $report->title,
            'headings' => $report->headings,
            'rows'     => $report->rows,
            'filters'  => $filters,
            'generatedAt' => now()->toDayDateTimeString(),
        ]);
    }

    /**
     * Export history with download links.
     */
    public function downloads(Request $request)
    {
        $jobs = ExportJob::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);

        return view('admin.reports.downloads', compact('jobs'));
    }

    /**
     * Stream a previously generated export file.
     */
    public function download(Request $request, ExportJob $exportJob): BinaryFileResponse
    {
        abort_unless($exportJob->user_id === $request->user()->id, 403);
        abort_unless($exportJob->isDownloadable(), 404);

        return response()->download(storage_path('app/' . $exportJob->file_path), $exportJob->file_name);
    }

    /**
     * Collect supported filter inputs from the request.
     */
    protected function filters(Request $request): array
    {
        return array_filter([
            'region_id'      => $request->get('region_id'),
            'district_id'    => $request->get('district_id'),
            'sub_county_id'  => $request->get('sub_county_id'),
            'parish_id'      => $request->get('parish_id'),
            'village_id'     => $request->get('village_id'),
            'status'         => $request->get('status'),
            'voter_category' => $request->get('voter_category'),
            'date_from'      => $request->get('date_from'),
            'date_to'        => $request->get('date_to'),
        ], fn ($v) => $v !== null && $v !== '');
    }
}
