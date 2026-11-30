<?php

namespace App\Services;

use ZipArchive;

/**
 * Builds a real .xlsx workbook without adding a heavy spreadsheet dependency.
 *
 * The generated file uses the Office Open XML format (a ZIP of XML parts), so it
 * opens directly in Microsoft Excel, LibreOffice, and Google Sheets. A CSV
 * fallback is used only on systems without PHP's ZipArchive extension.
 */
class ExcelExportService
{
    /**
     * Stream an Excel workbook containing the report title, active filters,
     * and the exact rows displayed on screen.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<string, string>  $filters
     */
    public function download(
        string $filename,
        string $title,
        array $headers,
        array $rows,
        array $filters = []
    ) {
        if (! class_exists(ZipArchive::class)) {
            return $this->downloadCsv($filename, $title, $headers, $rows, $filters);
        }

        $sheetXml = $this->buildSheetXml($title, $headers, $rows, $filters);
        $tempPath = tempnam(sys_get_temp_dir(), 'pickleball-report-') ?: sys_get_temp_dir().DIRECTORY_SEPARATOR.'pickleball-report.xlsx';
        $xlsxPath = $tempPath.'.xlsx';

        $zip = new ZipArchive();

        if ($zip->open($xlsxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            @unlink($tempPath);

            return $this->downloadCsv($filename, $title, $headers, $rows, $filters);
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelationshipsXml());
        $zip->addFromString('xl/workbook.xml', $this->workbookXml());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelationshipsXml());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        @unlink($tempPath);

        return response()->download(
            $xlsxPath,
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]
        )->deleteFileAfterSend(true);
    }

    /**
     * Build the worksheet XML. Filters are written above the table so an
     * exported file is self-describing when it is shared or printed later.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<string, string>  $filters
     */
    private function buildSheetXml(string $title, array $headers, array $rows, array $filters): string
    {
        $lastColumn = $this->columnName(max(count($headers), 1));
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $xml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        $xml .= '<dimension ref="A1:'.$lastColumn.(count($rows) + count($filters) + 5).'"/>';
        $xml .= '<sheetViews><sheetView workbookViewId="0"/></sheetViews>';

        // Give the price/status columns enough room to be readable on open.
        $xml .= '<cols>';
        foreach ($headers as $index => $header) {
            $width = $index === 0 ? 30 : (str_contains(strtolower($header), 'description') ? 58 : 22);
            $xml .= '<col min="'.($index + 1).'" max="'.($index + 1).'" width="'.$width.'" customWidth="1"/>';
        }
        $xml .= '</cols><sheetData>';

        $rowNumber = 1;
        $xml .= $this->rowXml($rowNumber++, [[$title, 's']]);
        $xml .= $this->rowXml($rowNumber++, [['Generated: '.now()->format('Y-m-d H:i:s'), 's']]);

        foreach ($filters as $label => $value) {
            $xml .= $this->rowXml($rowNumber++, [[$label.': '.$value, 's']]);
        }

        $xml .= '<row r="'.$rowNumber++.'"/>';

        $headerCells = [];
        foreach ($headers as $header) {
            $headerCells[] = [$header, 's'];
        }
        $xml .= $this->rowXml($rowNumber++, $headerCells);

        foreach ($rows as $row) {
            $cells = [];
            $column = 1;

            foreach ($headers as $header) {
                $value = $row[$header] ?? $row[$column - 1] ?? '';
                $style = str_contains(strtolower($header), 'price') ? 'currency' : 'text';
                $cells[] = [$value, $style];
                $column++;
            }

            $xml .= $this->rowXml($rowNumber++, $cells);
        }

        $xml .= '</sheetData></worksheet>';

        return $xml;
    }

    /**
     * @param  array<int, array{0: mixed, 1: string}>  $cells
     */
    private function rowXml(int $rowNumber, array $cells): string
    {
        $xml = '<row r="'.$rowNumber.'">';

        foreach ($cells as $index => [$value, $style]) {
            $reference = $this->columnName($index + 1).$rowNumber;
            $styleAttribute = $style === 'currency' ? ' s="2"' : '';

            if (is_int($value) || is_float($value)) {
                $xml .= '<c r="'.$reference.'"'.$styleAttribute.'><v>'.$value.'</v></c>';

                continue;
            }

            $xml .= '<c r="'.$reference.'" t="inlineStr"'.$styleAttribute.'>';
            $xml .= '<is><t xml:space="preserve">'.$this->escapeXml($value).'</t></is></c>';
        }

        return $xml.'</row>';
    }

    private function columnName(int $index): string
    {
        $name = '';

        while ($index > 0) {
            $index--;
            $name = chr(65 + ($index % 26)).$name;
            $index = intdiv($index, 26);
        }

        return $name;
    }

    private function escapeXml(mixed $value): string
    {
        $value = preg_replace('/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}\x{10000}-\x{10FFFF}]/u', '', (string) $value) ?? '';

        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            .'<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            .'<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            .'</Types>';
    }

    private function rootRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    private function workbookXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
            .'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            .'<sheets><sheet name="Report" sheetId="1" r:id="rId1"/></sheets></workbook>';
    }

    private function workbookRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            .'<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<numFmts count="1"><numFmt numFmtId="164" formatCode="&quot;$&quot;#,##0.00"/></numFmts>'
            .'<fonts count="2">'
            .'<font><sz val="11"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            .'<font><b/><sz val="11"/><color theme="1"/><name val="Calibri"/><family val="2"/></font>'
            .'</fonts>'
            .'<fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills>'
            .'<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="3">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            .'<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            .'<xf numFmtId="164" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
            .'</cellXfs>'
            .'</styleSheet>';
    }

    /**
     * Last-resort fallback for without ZipArchive. Excel opens UTF-8 CSV files
     * with the BOM, keeping the same title/filter/row content.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<string, mixed>>  $rows
     * @param  array<string, string>  $filters
     */
    private function downloadCsv(string $filename, string $title, array $headers, array $rows, array $filters)
    {
        $lines = [[$title], ['Generated: '.now()->format('Y-m-d H:i:s')]];

        foreach ($filters as $label => $value) {
            $lines[] = [$label.': '.$value];
        }

        $lines[] = [];
        $lines[] = $headers;

        foreach ($rows as $row) {
            $rowValues = [];
            foreach ($headers as $index => $header) {
                $rowValues[] = $row[$header] ?? $row[$index] ?? '';
            }
            $lines[] = $rowValues;
        }

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        foreach ($lines as $line) {
            fputcsv($handle, $line);
        }

        rewind($handle);
        $contents = stream_get_contents($handle);
        fclose($handle);

        return response($contents, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.str_replace('.xlsx', '.csv', $filename).'"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }
}
