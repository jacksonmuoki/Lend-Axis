<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportSchema
{
    protected static array $columnCache = [];

    protected static array $tableCache = [];

    protected static ?array $statusCache = null;

    /**
     * Return the actual columns available in a database table.
     */
    public static function columnsOf(string $table): array
    {
        if (!array_key_exists($table, self::$columnCache)) {
            self::$columnCache[$table] = Schema::hasTable($table)
                ? Schema::getColumnListing($table)
                : [];
        }

        return self::$columnCache[$table];
    }

    /**
     * Resolve a logical table name to the first existing configured table.
     */
    public static function table(string $logical): ?string
    {
        if (array_key_exists($logical, self::$tableCache)) {
            return self::$tableCache[$logical];
        }

        $candidates = config("reports.tables.{$logical}", [$logical]);

        foreach ((array) $candidates as $candidate) {
            if (is_string($candidate) && Schema::hasTable($candidate)) {
                return self::$tableCache[$logical] = $candidate;
            }
        }

        self::$tableCache[$logical] = null;

        return null;
    }

    /**
     * Resolve a logical field to an actual database column.
     */
    public static function col(string $logical, string $field): ?string
    {
        $table = self::table($logical);

        if (!$table) {
            return null;
        }

        $candidates = config(
            "reports.columns.{$logical}.{$field}",
            [$field]
        );

        $available = self::columnsOf($table);

        foreach ((array) $candidates as $candidate) {
            if (is_string($candidate) && in_array($candidate, $available, true)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Return a qualified SQL expression or NULL when unavailable.
     */
    public static function ex(
        string $logical,
        string $field,
        string $alias
    ): string {
        $column = self::col($logical, $field);

        if (!$column) {
            return 'NULL';
        }

        return $alias . '.' . $column;
    }

    /**
     * Build a person's display name.
     *
     * Uses a configured name column where available; otherwise combines
     * first and last names.
     */
    public static function personName(
        string $logical,
        string $alias
    ): string {
        $name = self::col($logical, 'name');

        if ($name) {
            return "COALESCE(NULLIF(TRIM({$alias}.{$name}), ''), '')";
        }

        $first = self::col($logical, 'first_name');
        $middle = self::col($logical, 'middle_name');
        $last = self::col($logical, 'last_name');

        $parts = [];

        if ($first) {
            $parts[] = "{$alias}.{$first}";
        }

        if ($middle) {
            $parts[] = "{$alias}.{$middle}";
        }

        if ($last) {
            $parts[] = "{$alias}.{$last}";
        }

        if (count($parts) > 0) {
            return "TRIM(CONCAT_WS(' ', " . implode(', ', $parts) . '))';
        }

        return "''";
    }

    /**
     * Get distinct loan statuses currently stored in the database.
     */
    public static function allStatuses(): array
    {
        if (self::$statusCache !== null) {
            return self::$statusCache;
        }

        $table = self::table('loans');
        $column = self::col('loans', 'status');

        if (!$table || !$column) {
            return self::$statusCache = [];
        }

        try {
            return self::$statusCache = DB::table($table)
                ->whereNotNull($column)
                ->select($column)
                ->distinct()
                ->orderBy($column)
                ->pluck($column)
                ->filter(fn ($value) => is_string($value) && trim($value) !== '')
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return self::$statusCache = [];
        }
    }

    /**
     * Standardise status text for comparisons.
     */
    public static function normalise(string $value): string
    {
        $value = strtolower(trim($value));

        $value = preg_replace('/[\s\-]+/', '_', $value);

        return preg_replace('/_+/', '_', $value) ?? $value;
    }

    /**
     * Return configured status values for a status group.
     *
     * The active group excludes closed and written-off loans.
     */
    public static function statuses(string $group): array
    {
        $configured = (array) config("reports.status.{$group}", []);

        $configured = array_values(array_unique(array_map(
            fn ($value) => self::normalise((string) $value),
            $configured
        )));

        if ($group === 'active') {
            $excluded = array_merge(
                (array) config('reports.status.closed', []),
                (array) config('reports.status.written_off', [])
            );

            $excluded = array_map(
                fn ($value) => self::normalise((string) $value),
                $excluded
            );

            $actual = self::allStatuses();

            if (count($actual)) {
                $actual = array_map(
                    fn ($value) => self::normalise((string) $value),
                    $actual
                );

                $active = array_values(array_diff($actual, $excluded));

                if (count($configured)) {
                    $active = array_values(array_intersect($active, $configured));
                }

                return array_values(array_unique($active));
            }

            return array_values(array_diff($configured, $excluded));
        }

        if (count($configured)) {
            return $configured;
        }

        return [];
    }

    /**
     * Clear cached schema information.
     *
     * Useful after migrations or schema changes during development.
     */
    public static function clearCache(): void
    {
        self::$columnCache = [];
        self::$tableCache = [];
        self::$statusCache = null;
    }
}
