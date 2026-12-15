<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\DoeBaselineService;
use Illuminate\Console\Command;
use Throwable;

class ImportDoeBaselinesCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'ikarga:import-doe-baselines {file : Path to the DOE weekly prevailing prices CSV file}';

    /**
     * @var string
     */
    protected $description = 'Import weekly DOE prevailing retail fuel prices by city, brand, and fuel grade from CSV';

    public function handle(DoeBaselineService $service): int
    {
        $filePath = (string) $this->argument('file');

        try {
            $count = $service->importFromCsv($filePath);
        } catch (Throwable $e) {
            $this->error('DOE baseline import failed: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf('Successfully imported %d DOE baseline records.', $count));

        return self::SUCCESS;
    }
}
