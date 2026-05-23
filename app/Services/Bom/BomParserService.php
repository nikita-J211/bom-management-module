<?php

namespace App\Services\Bom;

use App\Exceptions\BomParseException;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;

class BomParserService
{
    public function __construct(
        private readonly BomColumnMapper $columnMapper,
    ) {}

    /**
     * @return array{format: string, metadata: array<string, mixed>, lines: list<array<string, mixed>>}
     */
    public function parse(UploadedFile $file): array
    {
        $clientExtension = strtolower($file->getClientOriginalExtension() ?? '');
        if (! in_array($clientExtension, ['xls', 'xlsx', 'csv'], true)) {
            throw new BomParseException('Unsupported file type. Upload .xls, .xlsx, or .csv files only.');
        }

        $format = $this->resolveFileFormat($file);
        $rows = $this->readRows($file, $format);

        if (count($rows) < 2) {
            throw new BomParseException('The uploaded file appears to be empty.');
        }

        [$headerRowIndex, $columnMap] = $this->locateHeaderRow($rows);
        $format = $this->columnMapper->detectFormat($columnMap);
        $metadata = $this->extractMetadata($rows, $headerRowIndex);
        $lines = $this->extractLineItems($rows, $headerRowIndex, $columnMap);

        if ($lines === []) {
            throw new BomParseException('No BOM line items found. Ensure the file matches the expected template.');
        }

        return [
            'format' => $format,
            'metadata' => $metadata,
            'lines' => $lines,
        ];
    }

    /**
     * Detect format from file content (not only the client extension).
     */
    private function resolveFileFormat(UploadedFile $file): string
    {
        $path = $file->getRealPath();
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new BomParseException('Unable to read uploaded file.');
        }
        $magic = fread($handle, 4);
        fclose($handle);

        if ($magic === "PK\x03\x04") {
            return 'xlsx';
        }

        if ($magic !== false && str_starts_with($magic, "\xD0\xCF")) {
            return 'xls';
        }

        return 'csv';
    }

    /**
     * @return list<list<mixed>>
     */
    private function readRows(UploadedFile $file, string $format): array
    {
        if ($format === 'csv') {
            $handle = fopen($file->getRealPath(), 'r');
            if ($handle === false) {
                throw new BomParseException('Unable to read CSV file.');
            }
            $rows = [];
            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = $data;
            }
            fclose($handle);

            return $rows;
        }

        if ($format === 'xlsx' && ! class_exists(\ZipArchive::class)) {
            throw new BomParseException(
                'PHP zip extension is required for .xlsx files. In D:\\xampp\\php\\php.ini set extension=zip, then restart Apache or php artisan serve.'
            );
        }

        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, false);
        } catch (\Throwable $e) {
            throw new BomParseException('Unable to read Excel file: '.$e->getMessage(), previous: $e);
        }

        return $rows;
    }

    /**
     * @param  list<list<mixed>>  $rows
     * @return array{0: int, 1: array<string, int>}
     */
    private function locateHeaderRow(array $rows): array
    {
        $limit = min(20, count($rows));

        for ($i = 0; $i < $limit; $i++) {
            $headerCandidates = [];
            foreach ($rows[$i] as $colIndex => $cell) {
                if ($cell !== null && trim((string) $cell) !== '') {
                    $headerCandidates[$colIndex] = (string) $cell;
                }
            }

            $map = $this->columnMapper->mapColumns($headerCandidates);
            if ($map !== null) {
                return [$i, $map];
            }
        }

        throw new BomParseException(
            'Could not locate BOM header row. Expected columns such as PART NO., PART DESCRIPTION, QTY., and UNIT.'
        );
    }

    /**
     * @param  list<list<mixed>>  $rows
     * @return array<string, mixed>
     */
    private function extractMetadata(array $rows, int $headerRowIndex): array
    {
        $metadata = [];
        for ($i = 0; $i < $headerRowIndex; $i++) {
            $row = $rows[$i];
            $joined = strtolower(implode(' ', array_filter(array_map(
                fn ($v) => $v !== null ? trim((string) $v) : '',
                $row
            ))));

            if (str_contains($joined, 'bom no')) {
                $metadata['bom_number'] = $this->valueAfterLabel($row, 'bom');
            }
            if (str_contains($joined, 'customer')) {
                $metadata['customer'] = $this->valueAfterLabel($row, 'customer');
            }
            if (str_contains($joined, 'w.o')) {
                $metadata['work_order'] = $this->valueAfterLabel($row, 'w.o');
            }
        }

        return $metadata;
    }

    /**
     * @param  list<mixed>  $row
     */
    private function valueAfterLabel(array $row, string $labelFragment): ?string
    {
        foreach ($row as $index => $cell) {
            if ($cell === null) {
                continue;
            }
            if (str_contains(strtolower((string) $cell), $labelFragment)) {
                for ($j = $index + 1; $j < count($row); $j++) {
                    if (! empty(trim((string) ($row[$j] ?? '')))) {
                        return trim((string) $row[$j]);
                    }
                }
            }
        }

        return null;
    }

    /**
     * @param  list<list<mixed>>  $rows
     * @param  array<string, int>  $map
     * @return list<array<string, mixed>>
     */
    private function extractLineItems(array $rows, int $headerRowIndex, array $map): array
    {
        $lines = [];
        $lineNumber = 0;

        for ($i = $headerRowIndex + 1; $i < count($rows); $i++) {
            $row = $rows[$i];
            $description = $this->cell($row, $map['description'] ?? null);
            $qty = $this->numericCell($row, $map['quantity'] ?? null);

            if ($description === null && $qty === null) {
                continue;
            }

            if ($description === null || $qty === null || $qty <= 0) {
                continue;
            }

            $partNumber = $this->cell($row, $map['part_number'] ?? null);
            $itemCode = $this->cell($row, $map['item_code'] ?? null);
            $spec = $this->cell($row, $map['specification'] ?? null);
            $size = $this->cell($row, $map['size'] ?? null);

            if ($spec && $size) {
                $spec = $spec.' | '.$size;
            } elseif ($size) {
                $spec = $size;
            }

            $lineNumber++;
            $lines[] = [
                'line_number' => $lineNumber,
                'part_number' => $partNumber,
                'item_code' => $itemCode ?: $this->deriveItemCode($partNumber, $description),
                'description' => $description,
                'uom' => $this->cell($row, $map['uom'] ?? null) ?: 'NOS',
                'required_quantity' => $qty,
                'specification' => $spec,
                'allocated_to' => $this->cell($row, $map['allocated_to'] ?? null),
            ];
        }

        return $lines;
    }

    private function deriveItemCode(?string $partNumber, string $description): ?string
    {
        if ($partNumber && preg_match('/P\d+\./', $partNumber)) {
            return $partNumber;
        }

        return null;
    }

    /**
     * @param  list<mixed>  $row
     */
    private function cell(array $row, ?int $index): ?string
    {
        if ($index === null || ! array_key_exists($index, $row)) {
            return null;
        }

        $value = trim((string) ($row[$index] ?? ''));

        return $value !== '' && $value !== '-' ? $value : null;
    }

    /**
     * @param  list<mixed>  $row
     */
    private function numericCell(array $row, ?int $index): ?float
    {
        $value = $this->cell($row, $index);
        if ($value === null) {
            return null;
        }

        $normalized = str_replace([',', ' '], '', $value);

        return is_numeric($normalized) ? (float) $normalized : null;
    }
}
