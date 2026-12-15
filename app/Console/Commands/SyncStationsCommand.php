<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\GooglePlacesStationService;
use Illuminate\Console\Command;
use Throwable;

class SyncStationsCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'ikarga:sync-stations
        {--lat=14.5995 : Center latitude (default: Manila)}
        {--lng=120.9842 : Center longitude (default: Manila)}
        {--radius=5000 : Search radius in meters (100 to 50000)}';

    /**
     * @var string
     */
    protected $description = 'Sync nearby fuel stations and opportunistic fuelOptions prices from Google Places API (New) into local PostGIS cache';

    public function handle(GooglePlacesStationService $service): int
    {
        $lat = (float) $this->option('lat');
        $lng = (float) $this->option('lng');
        $radius = (float) $this->option('radius');

        if ($lat < -90.0 || $lat > 90.0 || $lng < -180.0 || $lng > 180.0) {
            $this->error('Invalid coordinates: latitude must be between -90 and 90, longitude between -180 and 180.');

            return self::INVALID;
        }

        if ($radius < 100.0 || $radius > 50000.0) {
            $this->error('Invalid radius: must be between 100 and 50000 meters.');

            return self::INVALID;
        }

        $this->info(sprintf('Syncing stations near (%.6f, %.6f) within %.0fm...', $lat, $lng, $radius));

        try {
            $result = $service->syncNearby($lat, $lng, $radius);
        } catch (Throwable $e) {
            $this->error('Station sync failed: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            'Sync complete: %d stations upserted, %d google_places prices recorded.',
            $result['stations_synced'],
            $result['prices_recorded']
        ));

        return self::SUCCESS;
    }
}
