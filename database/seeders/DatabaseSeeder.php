<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Runs database/thingy-seed.sql as-is.
     * The SQL reads current_setting('app.schema', true) and defaults to 'thingy'.
     */
    public function run(): void
    {
        // Load the raw SQL file
        $path = base_path('database/pingpong-seed.sql');
        $sql = file_get_contents($path);

        // Run the SQL script
        DB::unprepared($sql);

        // Show a message in the Artisan console
        $this->command?->info('Database seeded using pingpong-seed.sql');
    }
}
