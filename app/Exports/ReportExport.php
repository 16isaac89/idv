<?php

namespace App\Exports;

use App\Exports\Writers\CsvWriter;
use App\Exports\Writers\XlsxWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Generic report export.
 *
 * Wraps a title + heading list + associative row data and can:
 *   - write the report to disk (used by the queued ExportReportJob), or
 *   - stream a download straight back to the browser (used by ReportController).
 *
 * Supported formats: csv, xlsx. PDF is produced separately via a printable Blade
 * view (see ReportController@print) so no PDF engine dependency is required.
 */
class ReportExport
{
    public string $title;

    /** @var array<int, string> */
    public array $headings;

    /** @var array<int, array<string, mixed>> */
    public array $rows;

    /**
     * @param array<int, array<string, mixed>> $rows
     * @param array<int, string>|null          $headings
     */
    public function __construct(string $title, array $rows, ?array $headings = null)
    {
        $this->title = $title;
        $this->rows = $rows;
        $this->headings = $headings ?? (empty($rows) ? [] : array_keys($rows[0]));
    }

    public function rowCount(): int
    {
        return count($this->rows);
    }

    /**
     * Persist the report to an absolute filesystem path.
     */
    public function writeToFile(string $path, string $format = 'csv'): void
    {
        if (strtolower($format) === 'xlsx') {
            XlsxWriter::toFile($this->rows, $path, $this->headings, $this->title);
            return;
        }

        CsvWriter::toFile($this->rows, $path, $this->headings);
    }

    /**
     * Build a streamed download response for the browser.
     */
    public function download(string $filename, string $format = 'csv'): StreamedResponse
    {
        $format = strtolower($format);

        if ($format === 'xlsx') {
            $tmp = tempnam(sys_get_temp_dir(), 'rpt_') . '.xlsx';
            XlsxWriter::toFile($this->rows, $tmp, $this->headings, $this->title);

            return response()->streamDownload(function () use ($tmp) {
                readfile($tmp);
                @unlink($tmp);
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        }

        $contents = CsvWriter::toString($this->rows, $this->headings);

        return response()->streamDownload(function () use ($contents) {
            echo $contents;
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
