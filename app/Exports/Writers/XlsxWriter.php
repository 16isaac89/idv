<?php

namespace App\Exports\Writers;

use RuntimeException;
use ZipArchive;

/**
 * Dependency-free XLSX writer.
 *
 * Produces a valid Office Open XML spreadsheet (.xlsx) using PHP's bundled
 * ZipArchive extension only — no PhpSpreadsheet / Maatwebsite required.
 *
 * Values are written as inline strings (numbers are detected and written as
 * numeric cells) and the header row is bold via a single named style.
 */
class XlsxWriter
{
    /**
     * @param array<int, array<string, mixed>> $rows
     * @param array<int, string>|null          $headings
     */
    public static function toFile(array $rows, string $path, ?array $headings = null, string $sheetName = 'Report'): void
    {
        if (!class_exists(ZipArchive::class)) {
            throw new RuntimeException('The PHP zip extension is required to export XLSX files.');
        }

        $headings = $headings ?? (empty($rows) ? [] : array_keys($rows[0]));

        $dir = dirname($path);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        // Build the matrix: header row first, then data.
        $matrix = [];
        if (!empty($headings)) {
            $matrix[] = array_values($headings);
        }
        foreach ($rows as $row) {
            $line = [];
            foreach ($headings as $key) {
                $line[] = $row[$key] ?? '';
            }
            $matrix[] = $line;
        }

        $sheetXml = self::buildSheetXml($matrix, !empty($headings));

        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Unable to create XLSX archive at ' . $path);
        }

        $zip->addFromString('[Content_Types].xml', self::contentTypes());
        $zip->addFromString('_rels/.rels', self::rootRels());
        $zip->addFromString('xl/workbook.xml', self::workbook($sheetName));
        $zip->addFromString('xl/_rels/workbook.xml.rels', self::workbookRels());
        $zip->addFromString('xl/styles.xml', self::styles());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        $zip->close();
    }

    /**
     * @param array<int, array<int, mixed>> $matrix
     */
    protected static function buildSheetXml(array $matrix, bool $hasHeader): string
    {
        $rowsXml = '';

        foreach ($matrix as $rowIndex => $cells) {
            $rowNumber = $rowIndex + 1;
            $isHeader = $hasHeader && $rowIndex === 0;
            $cellsXml = '';

            foreach ($cells as $colIndex => $value) {
                $ref = self::columnLetter($colIndex + 1) . $rowNumber;
                $style = $isHeader ? ' s="1"' : '';

                if (!$isHeader && self::looksNumeric($value)) {
                    $cellsXml .= '<c r="' . $ref . '"' . $style . '><v>' . $value . '</v></c>';
                } else {
                    $cellsXml .= '<c r="' . $ref . '"' . $style . ' t="inlineStr"><is><t xml:space="preserve">'
                        . self::escape(self::stringify($value)) . '</t></is></c>';
                }
            }

            $rowsXml .= '<row r="' . $rowNumber . '">' . $cellsXml . '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetData>' . $rowsXml . '</sheetData></worksheet>';
    }

    protected static function looksNumeric($value): bool
    {
        return (is_int($value) || is_float($value))
            || (is_string($value) && preg_match('/^-?\d+(\.\d+)?$/', $value) === 1
                && strlen((string) $value) < 15); // avoid mangling long ids/phones
    }

    protected static function columnLetter(int $index): string
    {
        $letter = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $index = intdiv($index - 1, 26);
        }

        return $letter;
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

    protected static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }

    protected static function contentTypes(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    protected static function rootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    protected static function workbook(string $sheetName): string
    {
        $name = self::escape(mb_substr($sheetName, 0, 31) ?: 'Report');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $name . '" sheetId="1" r:id="rId1"/></sheets></workbook>';
    }

    protected static function workbookRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    protected static function styles(): string
    {
        // Two fonts (normal + bold); cellXfs index 1 = bold header.
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="1"><fill><patternFill patternType="none"/></fill></fills>'
            . '<borders count="1"><border/></borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="2">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>';
    }
}
