<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Schema;

trait SchemaInspectable
{
    /** @var array<string, array<int, string>> */
    private static array $cachedColumnsByTable = [];

    /**
     * @return array<int, string>
     */
    public static function tableColumns(): array
    {
        $table = (new static())->getTable();

        if (! array_key_exists($table, self::$cachedColumnsByTable)) {
            try {
                self::$cachedColumnsByTable[$table] = Schema::getColumnListing($table);
            } catch (\Throwable) {
                self::$cachedColumnsByTable[$table] = [];
            }
        }

        return self::$cachedColumnsByTable[$table];
    }

    public static function tableHasColumn(string $column): bool
    {
        return in_array($column, static::tableColumns(), true);
    }

    /**
     * @param  array<int, string>  $candidates
     */
    public static function firstExistingColumn(array $candidates): ?string
    {
        $columns = static::tableColumns();

        foreach ($candidates as $candidate) {
            if (in_array($candidate, $columns, true)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Ambil nilai atribut pertama yang terisi dari daftar kandidat kolom, dengan fallback aman.
     *
     * @param  array<int, string>  $keys
     */
    protected function firstFilledAttribute(array $keys, mixed $default = null): mixed
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $this->attributes)) {
                $val = $this->attributes[$key];
                if ($val !== null && $val !== '') {
                    return $val;
                }
            }
        }

        return $default;
    }
}
