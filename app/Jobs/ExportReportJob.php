<?php

namespace App\Jobs;

use App\Models\ExportJob;
use App\Models\User;
use App\Services\ExportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

/**
 * Generates a report file (csv/xlsx) on the queue and records the result on the
 * ExportJob row. Uses ExportService + the dependency-free writers — no external
 * spreadsheet package required.
 */
class ExportReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    public int $backoff = 60;

    protected int $exportJobId;

    public function __construct(ExportJob $exportJob)
    {
        $this->exportJobId = $exportJob->id;
    }

    public function handle(ExportService $exportService): void
    {
        $exportJob = ExportJob::find($this->exportJobId);
        if (!$exportJob) {
            return;
        }

        $exportJob->update(['status' => 'processing']);

        try {
            $user = User::findOrFail($exportJob->user_id);
            $filters = $exportJob->filters ?? [];
            $format = $filters['format'] ?? 'csv';

            $report = $exportService->buildReport($exportJob->type, $user, $filters);

            $relativePath = 'exports/' . $user->id . '/' . $exportJob->file_name;
            $absolutePath = storage_path('app/' . $relativePath);

            $report->writeToFile($absolutePath, $format);

            $exportJob->update([
                'status'    => 'completed',
                'file_path' => $relativePath,
            ]);
        } catch (Throwable $e) {
            $exportJob->update([
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    public function failed(?Throwable $exception): void
    {
        ExportJob::where('id', $this->exportJobId)->update([
            'status'        => 'failed',
            'error_message' => $exception ? $exception->getMessage() : 'Unknown error',
        ]);
    }
}
