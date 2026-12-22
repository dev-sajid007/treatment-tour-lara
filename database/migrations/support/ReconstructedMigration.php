<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Base class for migrations that were reconstructed after the fact.
 *
 * The live database already contains most of these tables and columns, but has
 * no record of these migration files. So:
 *
 *  - up()   skips any table, column or foreign key that already exists;
 *  - down() removes only what up() really created, which it recognises by a
 *           marker. Tables and data that were there before are never dropped.
 *
 * Laravel only loads "*_*.php" files directly inside database/migrations, so
 * nothing in this support/ folder is ever run as a migration.
 */
abstract class ReconstructedMigration extends Migration
{
    private const MARKER = 'reconstructed-by-migration';

    protected function createIfMissing(string $table, Closure $definition): void
    {
        if ($this->inspect(fn () => Schema::hasTable($table))) {
            return;
        }

        Schema::create($table, function (Blueprint $blueprint) use ($definition) {
            $definition($blueprint);
            $blueprint->comment(self::MARKER);
        });
    }

    protected function dropIfReconstructed(string $table): void
    {
        if ($this->hasMarker('tables', 'TABLE_COMMENT', ['TABLE_NAME' => $table])) {
            Schema::drop($table);
        }
    }

    /**
     * @param  array<string, Closure>  $columns  column name => fn (Blueprint $table) => column definition
     * @return array<int, string>  the columns that were really added
     */
    protected function addColumnsIfMissing(string $table, array $columns): array
    {
        $missing = array_filter(
            $columns,
            fn (string $column) => ! $this->inspect(fn () => Schema::hasColumn($table, $column)),
            ARRAY_FILTER_USE_KEY
        );

        if ($missing !== []) {
            Schema::table($table, function (Blueprint $blueprint) use ($missing) {
                foreach ($missing as $definition) {
                    $definition($blueprint)->comment(self::MARKER);
                }
            });
        }

        return array_keys($missing);
    }

    /**
     * @param  array<int, string>  $columns
     * @param  array<int, string>  $foreign  columns whose foreign key must be dropped first
     */
    protected function dropColumnsIfReconstructed(string $table, array $columns, array $foreign = []): void
    {
        $ours = array_values(array_filter($columns, fn (string $column) => $this->hasMarker(
            'columns',
            'COLUMN_COMMENT',
            ['TABLE_NAME' => $table, 'COLUMN_NAME' => $column]
        )));

        if ($ours === []) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($ours, $foreign) {
            foreach (array_intersect($foreign, $ours) as $column) {
                $blueprint->dropForeign([$column]);
            }

            $blueprint->dropColumn($ours);
        });
    }

    /** Is there already a foreign key on this column, whatever its name? */
    protected function hasForeignKeyOn(string $table, string $column): bool
    {
        return $this->existsInSchema('key_column_usage', ['TABLE_NAME' => $table, 'COLUMN_NAME' => $column], true);
    }

    protected function hasForeignKeyNamed(string $table, string $name): bool
    {
        return $this->existsInSchema('key_column_usage', ['TABLE_NAME' => $table, 'CONSTRAINT_NAME' => $name], true);
    }

    private function hasMarker(string $view, string $commentColumn, array $where): bool
    {
        return $this->existsInSchema($view, $where + [$commentColumn => self::MARKER]);
    }

    private function existsInSchema(string $view, array $where, bool $foreignKeysOnly = false): bool
    {
        return $this->inspect(fn () => DB::table("information_schema.{$view}")
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where($where)
            ->when($foreignKeysOnly, fn ($query) => $query->whereNotNull('REFERENCED_TABLE_NAME'))
            ->exists());
    }

    /**
     * Turns VARCHAR columns into TEXT. A column that is already TEXT (or anything
     * other than VARCHAR) is left exactly as it is.
     *
     * @param  array<int, string>  $columns
     */
    protected function widenToTextIfVarchar(string $table, array $columns): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ($columns as $column) {
            if ($this->columnType($table, $column) === 'varchar') {
                DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` TEXT NULL COMMENT '".self::MARKER."'");
            }
        }
    }

    /**
     * Undoes widenToTextIfVarchar(), for the columns it really changed.
     *
     * @param  array<int, string>  $columns
     */
    protected function narrowWidenedColumns(string $table, array $columns, int $length): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        foreach ($columns as $column) {
            if ($this->hasMarker('columns', 'COLUMN_COMMENT', ['TABLE_NAME' => $table, 'COLUMN_NAME' => $column])) {
                DB::statement("ALTER TABLE `{$table}` MODIFY `{$column}` VARCHAR({$length}) NULL COMMENT ''");
            }
        }
    }

    private function columnType(string $table, string $column): ?string
    {
        return $this->inspect(fn () => DB::table('information_schema.columns')
            ->where('TABLE_SCHEMA', DB::getDatabaseName())
            ->where(['TABLE_NAME' => $table, 'COLUMN_NAME' => $column])
            ->value('DATA_TYPE'));
    }

    /** Run a read-only check for real, even under "migrate --pretend". */
    private function inspect(Closure $check): mixed
    {
        return DB::connection()->withoutPretending($check);
    }
}
