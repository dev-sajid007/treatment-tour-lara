<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Reads seed rows from database/seeders/data/{name}.json.
 *
 * The data was collected from the live site, and rows keep their live ids,
 * because menus and links refer to them (for example /doctors/{country}/{category}).
 * Seeding is safe to repeat: an existing row with the same id is updated.
 */
trait SeedsFromJson
{
    protected function data(string $name): array
    {
        return json_decode(File::get(database_path("seeders/data/{$name}.json")), true, 512, JSON_THROW_ON_ERROR);
    }

    protected function upsertFromJson(string $table, ?string $file = null): void
    {
        $now = now();

        $rows = array_map(fn (array $row) => $row + ['created_at' => $now, 'updated_at' => $now], $this->data($file ?? $table));

        foreach (array_chunk($rows, 50) as $chunk) {
            DB::table($table)->upsert($chunk, ['id'], array_values(array_diff(array_keys($chunk[0]), ['id', 'created_at'])));
        }
    }

    /** Fills the single row that tables such as settings hold, keeping its id. */
    protected function fillSingleRow(string $table): void
    {
        $values = $this->data($table) + ['updated_at' => now()];
        $id = DB::table($table)->value('id');

        $id
            ? DB::table($table)->where('id', $id)->update($values)
            : DB::table($table)->insert($values + ['created_at' => now()]);
    }

    /** Copies an image shipped with the seed data into storage/app/public, unless it is already there. */
    protected function publishImage(?string $path): void
    {
        $source = database_path("seeders/data/images/{$path}");
        $target = storage_path("app/public/{$path}");

        if ($path && File::exists($source) && ! File::exists($target)) {
            File::ensureDirectoryExists(dirname($target));
            File::copy($source, $target);
        }
    }
}
