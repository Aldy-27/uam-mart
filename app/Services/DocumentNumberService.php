<?php

namespace App\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class DocumentNumberService
{
    /**
     * Generate a sequential date-based document number, e.g. PO-20261210-0001.
     */
    public function generate(
        string $prefix,
        string $table,
        string $column,
        ?CarbonInterface $date = null,
        int $padLength = 4,
    ): string {
        $dateSegment = ($date ?? now())->format('Ymd');
        $basePrefix = strtoupper($prefix).'-'.$dateSegment.'-';

        $latestNumber = DB::table($table)
            ->where($column, 'like', $basePrefix.'%')
            ->orderByDesc($column)
            ->value($column);

        $nextSequence = 1;

        if (is_string($latestNumber) && str_starts_with($latestNumber, $basePrefix)) {
            $numericPart = substr($latestNumber, strlen($basePrefix));
            if (ctype_digit($numericPart)) {
                $nextSequence = ((int) $numericPart) + 1;
            }
        }

        return $basePrefix.str_pad((string) $nextSequence, $padLength, '0', STR_PAD_LEFT);
    }

    /**
     * Generate a simple sequential master code, e.g. VND-001 or PNT-001.
     */
    public function generateMasterCode(
        string $prefix,
        string $table,
        string $column,
        int $padLength = 3,
    ): string {
        $basePrefix = strtoupper($prefix).'-';

        $latestCode = DB::table($table)
            ->where($column, 'like', $basePrefix.'%')
            ->orderByDesc($column)
            ->value($column);

        $nextSequence = 1;

        if (is_string($latestCode) && str_starts_with($latestCode, $basePrefix)) {
            $numericPart = substr($latestCode, strlen($basePrefix));
            if (ctype_digit($numericPart)) {
                $nextSequence = ((int) $numericPart) + 1;
            }
        }

        return $basePrefix.str_pad((string) $nextSequence, $padLength, '0', STR_PAD_LEFT);
    }
}

