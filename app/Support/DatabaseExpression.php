<?php

namespace App\Support;

use Illuminate\Database\Query\Expression;
use Illuminate\Support\Facades\DB;

class DatabaseExpression
{
    public static function addMonths(string $column, int|string $months): Expression
    {
        $driver = DB::getDriverName();

        if (is_int($months)) {
            $months = (string) $months;
        }

        if ($driver === 'sqlite') {
            $modifier = is_numeric($months) ? "'".$months." months'" : "'+' || ".$months." || ' months'";

            return DB::raw('DATE('.$column.', '.$modifier.')');
        }

        if ($driver === 'pgsql') {
            return DB::raw("date(".$column." + interval '1 month' * ".$months.')');
        }

        if ($driver === 'sqlsrv') {
            return DB::raw('DATEADD(month, '.$months.', '.$column.')');
        }

        return DB::raw('DATE_ADD('.$column.', INTERVAL '.$months.' MONTH)');
    }

    public static function concatenatedLike(array $columns): string
    {
        $mappedColumns = collect($columns)->map(fn ($column) => DB::getTablePrefix().$column)->toArray();

        if (DB::getDriverName() === 'sqlite') {
            return implode("||' '||", $mappedColumns).' LIKE ?';
        }

        return 'CONCAT('.implode(", ' ', ", $mappedColumns).') LIKE ?';
    }
}
