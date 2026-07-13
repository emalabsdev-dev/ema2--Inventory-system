<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use RuntimeException;
use ZipArchive;

class ReportExportService
{
    /**
     * @param  array<string, mixed>  $report
     * @return array{content: string, filename: string, mime: string}
     */
    public function export(array $report, string $format, User $user): array
    {
        $type = $this->string(data_get($report, 'meta.type', 'report'));
        $filename = 'report-'.$type.'-'.now()->format('Ymd-His').'.'.$format;

        return match ($format) {
            'xlsx' => ['content' => $this->xlsx($report), 'filename' => $filename, 'mime' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
            'pdf' => ['content' => $this->pdf($report, $user), 'filename' => $filename, 'mime' => 'application/pdf'],
            default => ['content' => $this->csv($report), 'filename' => str_replace('.csv', '', $filename).'.csv', 'mime' => 'text/csv; charset=UTF-8'],
        };
    }

    /** @param array<string, mixed> $report */
    public function csv(array $report): string
    {
        $handle = fopen('php://temp', 'r+');
        if ($handle === false) {
            return '';
        }

        fputcsv($handle, $this->columns($report));
        foreach ($this->rows($report) as $row) {
            /** @var array<int, string> $values */
            $values = array_map(fn (mixed $value): string => $this->string($value), array_values($row));
            fputcsv($handle, $values);
        }

        rewind($handle);
        $content = stream_get_contents($handle) ?: '';
        fclose($handle);

        return $content;
    }

    /** @param array<string, mixed> $report */
    public function xlsx(array $report): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('ZipArchive is required to generate XLSX reports.');
        }

        $path = tempnam(sys_get_temp_dir(), 'report-xlsx-');
        if ($path === false) {
            throw new RuntimeException('Unable to create temporary XLSX file.');
        }

        $zip = new ZipArchive;
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>');
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Reporte" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->worksheetXml($report));
        $zip->close();

        $content = file_get_contents($path) ?: '';
        unlink($path);

        return $content;
    }

    /** @param array<string, mixed> $report */
    public function pdf(array $report, User $user): string
    {
        $title = $this->string(data_get($report, 'meta.title', 'Reporte'));
        $filters = $this->string(json_encode(data_get($report, 'meta.filters', []), JSON_UNESCAPED_UNICODE));
        $lines = ['InventoryPro', $title, 'Generado: '.now()->format('Y-m-d H:i:s'), 'Usuario: '.$user->name, 'Filtros: '.$filters, 'Pagina 1 de 1', ''];
        $lines[] = implode(' | ', $this->columns($report));
        foreach (array_slice($this->rows($report), 0, 32) as $row) {
            $lines[] = mb_substr(implode(' | ', array_map(fn (mixed $value): string => $this->string($value), array_values($row))), 0, 115);
        }
        $lines[] = '';
        $lines[] = 'Totales: '.$this->string(json_encode(data_get($report, 'totals', []), JSON_UNESCAPED_UNICODE));

        $stream = 'BT /F1 10 Tf 40 790 Td 14 TL';
        foreach ($lines as $line) {
            $stream .= ' ('.$this->pdfText($line).') Tj T*';
        }
        $stream .= ' ET';

        $objects = [
            '1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj',
            '2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj',
            '3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj',
            '4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Helvetica >> endobj',
            '5 0 obj << /Length '.strlen($stream).' >> stream'."\n".$stream."\nendstream endobj",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object."\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n0000000000 65535 f \n";
        foreach (array_slice($offsets, 1) as $offset) {
            $pdf .= str_pad((string) $offset, 10, '0', STR_PAD_LEFT)." 00000 n \n";
        }
        $pdf .= 'trailer << /Size '.(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }

    /** @param array<string, mixed> $report */
    private function worksheetXml(array $report): string
    {
        $bodyRows = array_map(fn (array $row): array => array_values($row), $this->rows($report));
        $rows = [array_values($this->columns($report)), ...$bodyRows];
        $xml = '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 1;
            $xml .= '<row r="'.$rowNumber.'">';
            foreach ($row as $column => $value) {
                $cell = $this->cellName($column, $rowNumber);
                $xml .= '<c r="'.$cell.'" t="inlineStr"><is><t>'.htmlspecialchars($this->string($value), ENT_XML1).'</t></is></c>';
            }
            $xml .= '</row>';
        }

        return $xml.'</sheetData></worksheet>';
    }

    private function cellName(int $column, int $row): string
    {
        $name = '';
        $column++;
        while ($column > 0) {
            $mod = ($column - 1) % 26;
            $name = chr(65 + $mod).$name;
            $column = intdiv($column - $mod, 26);
        }

        return $name.$row;
    }

    /**
     * @param  array<string, mixed>  $report
     * @return list<string>
     */
    private function columns(array $report): array
    {
        $columns = data_get($report, 'columns', []);

        return is_array($columns) ? array_values(array_map(fn (mixed $column): string => $this->string($column), $columns)) : [];
    }

    /**
     * @param  array<string, mixed>  $report
     * @return array<int, array<string, mixed>>
     */
    private function rows(array $report): array
    {
        $rows = data_get($report, 'rows', []);

        if (! is_array($rows)) {
            return [];
        }

        $result = [];
        foreach ($rows as $row) {
            if (is_array($row)) {
                /** @var array<string, mixed> $typedRow */
                $typedRow = $row;
                $result[] = $typedRow;
            }
        }

        return $result;
    }

    private function string(mixed $value): string
    {
        if (is_array($value)) {
            return (string) json_encode($value, JSON_UNESCAPED_UNICODE);
        }

        return is_scalar($value) || $value === null ? (string) $value : '';
    }

    private function pdfText(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], iconv('UTF-8', 'Windows-1252//TRANSLIT', $value) ?: $value);
    }
}
