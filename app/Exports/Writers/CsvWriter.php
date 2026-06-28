<?php

namespace App\Exports\Writers;

/**
 * Dependency-free CSV writer.
 *
 * Accepts an array of associative rows (keys become the header row) and writes
 * a UTF-8 CSV (with BOM for Excel compatibility) either to a path or to a string.
 * No external packages required.
 */
class CsvWriter
{
    /**
     * @param array<int, array<string, mixed>> $rows
     * @param array<int, string>|null          $headings Optional explicit headings; defaults to keys of first row.
     */
    public static function toString(array $rows, ?array $headings = null): string
    {
        $headings = $headings ?? (empty($rows) ? [] : array_keys($rows[0]));

        $handle = fopen('php://temp', 'r+');

        // UTF-8 BOM so Excel opens accented characters correctly.
        fwrite($handle, "\xEF\xBB\xBF");

        if (!empty($headings)) {
            fputcsv($handle, $headings);
        }

        foreach ($rows as $row) {
            $line = [];
            foreach ($headings as $key) {
                $line[] = self::stringify($row[$key] ?? '');
            }
            fputcsv($handle, $line);
        }

        rewind($handle);
        $contents = stream_get_contents($handle);
        fclose($handle);

        return $contents;
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    public static function toFile(array $rows, string $path, ?array $headings = null): void
    {
        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($path, self::toString($rows, $headings));
    }

    protected static function stringify($value): string
    {
        if (is_array($value)) {
            return implode('; ', array_map([self::class, 'stringify'], $value));
        }
        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }
        if (is_null($value)) {
            return '';
        }

        return (string) $value;
    }
}
