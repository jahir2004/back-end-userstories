<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSql extends Command
{
    protected $signature = 'db:import-sql {path : Path to SQL file}';
    protected $description = 'Import a raw SQL file into the current database connection';

    public function handle(): int
    {
        $path = $this->argument('path');

        if (!is_file($path)) {
            $this->error("File not found: {$path}");
            return self::FAILURE;
        }

        $sql = file_get_contents($path);
        if ($sql === false || trim($sql) === '') {
            $this->error('SQL file is empty or unreadable');
            return self::FAILURE;
        }

        try {
            // Normalize SQL: remove DELIMITER directives and convert // to ;
            $normalized = [];
            foreach (preg_split('/\r?\n/', $sql) as $line) {
                $trim = trim($line);
                if ($trim === '') { $normalized[] = $line; continue; }
                if (str_starts_with($trim, 'DELIMITER')) {
                    // skip delimiter directives
                    continue;
                }
                // Replace end markers // with ; at end of line
                if (str_ends_with($trim, '//')) {
                    $line = rtrim($line);
                    $line = substr($line, 0, -2) . ';';
                }
                $normalized[] = $line;
            }
            $prepared = implode("\n", $normalized);

            // Split into individual statements by semicolon at line end to avoid issues
            $statements = array_filter(array_map('trim', preg_split('/;\s*\n/', $prepared)));
            foreach ($statements as $stmt) {
                if ($stmt === '') continue;
                DB::unprepared($stmt . ';');
            }
            $this->info('SQL import completed successfully.');
            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Import failed: ' . $e->getMessage());
            return self::FAILURE;
        }
    }
}
