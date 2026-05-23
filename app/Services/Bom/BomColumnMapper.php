<?php

namespace App\Services\Bom;

class BomColumnMapper
{
    /** @var array<string, list<string>> */
    private const HEADER_ALIASES = [
        'part_number' => ['part no', 'part no.', 'part  no', 'part  no.', 'sr no', 'sr. no'],
        'description' => ['part discription', 'part description', 'description', 'item description'],
        'item_code' => ['part code', 'item code', 'material code', 'code'],
        'specification' => ['material specification', 'specification', 'material grade', 'material spec'],
        'size' => ['size of material', 'size'],
        'quantity' => ['qty', 'qty.', 'quantity', 'required qty', 'required quantity'],
        'uom' => ['unit', 'uom', 'unit of measure'],
        'allocated_to' => ['allocated to', 'department', 'role', 'assignee', 'allocated to (department / role)'],
        'remarks' => ['remarks', 'remark'],
    ];

    /**
     * @param  array<int, string|null>  $headerRow  column index (0-based) => header label
     * @return array<string, int>|null
     */
    public function mapColumns(array $headerRow): ?array
    {
        $normalized = [];
        foreach ($headerRow as $index => $label) {
            if ($label === null || trim((string) $label) === '') {
                continue;
            }
            $normalized[$index] = $this->normalizeHeader((string) $label);
        }

        $hasPart = $this->containsAny($normalized, ['part no', 'part  no', 'part no.']);
        $hasQty = $this->containsAny($normalized, ['qty', 'qty.', 'quantity']);

        if (! $hasPart || ! $hasQty) {
            return null;
        }

        $map = [];
        foreach (self::HEADER_ALIASES as $field => $aliases) {
            foreach ($normalized as $index => $header) {
                foreach ($aliases as $alias) {
                    if ($header === $alias || str_contains($header, $alias)) {
                        $map[$field] = $index;
                        break 2;
                    }
                }
            }
        }

        if (! isset($map['description'])) {
            return null;
        }

        return $map;
    }

    public function detectFormat(array $map): string
    {
        return isset($map['item_code']) ? 'rev1' : 'rev2';
    }

    private function normalizeHeader(string $header): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $header)));
    }

    /**
     * @param  array<int, string>  $normalized
     * @param  list<string>  $needles
     */
    private function containsAny(array $normalized, array $needles): bool
    {
        foreach ($normalized as $header) {
            foreach ($needles as $needle) {
                if ($header === $needle || str_contains($header, $needle)) {
                    return true;
                }
            }
        }

        return false;
    }
}
