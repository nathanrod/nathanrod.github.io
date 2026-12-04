<?php

namespace LeasewebCloud\Addon;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

use Illuminate\Database\Capsule\Manager as Capsule;

/**
 * Centralises region definitions, API key retrieval, and API client creation.
 */
class RegionService
{
    /** Canonical Leaseweb Public Cloud region IDs. */
    const REGIONS = [
        'eu-west-3'      => 'EU West 3 (Netherlands)',
        'eu-west-2'      => 'EU West 2 (United Kingdom)',
        'ca-central-1'   => 'Canada Central',
        'eu-central-1'   => 'EU Central (Germany)',
        'us-east-1'      => 'US East 1',
        'us-west-1'      => 'US West 1',
        'us-west-2'      => 'US West 2',
        'ap-southeast-1' => 'AP Southeast 1 (Singapore)',
        'ap-southeast-2' => 'AP Southeast 2 (Australia)',
        'ap-northeast-1' => 'AP Northeast 1 (Japan)',
    ];

    /**
     * All region IDs and their display labels.
     */
    public static function all(): array
    {
        return self::REGIONS;
    }

    /**
     * Alias used by settings page.
     */
    public static function liveRegions(): array
    {
        return self::REGIONS;
    }

    /**
     * Returns only regions that have a non-empty API key stored in the DB.
     * [ slug => apikey ]
     */
    public static function configured(): array
    {
        $rows = Capsule::table('mod_wmleasewebcloud')
            ->whereNotNull('apikey')
            ->where('apikey', '!=', '')
            ->get();

        $keys = [];
        foreach ($rows as $row) {
            $keys[$row->region] = $row->apikey;
        }

        return $keys;
    }

    /**
     * Returns all stored region keys (including empty), keyed by slug.
     * Used for the settings form to show current values.
     */
    public static function allStored(): array
    {
        $rows = Capsule::table('mod_wmleasewebcloud')->get();
        $keys = [];
        foreach ($rows as $row) {
            $keys[$row->region] = $row->apikey;
        }
        return $keys;
    }

    /**
     * Saves API keys for all regions from a posted array [ regionId => apiKey ].
     */
    public static function saveKeys(array $posted): void
    {
        foreach (self::REGIONS as $regionId => $label) {
            $apiKey = trim($posted[$regionId] ?? '');
            Capsule::table('mod_wmleasewebcloud')->updateOrInsert(
                ['region' => $regionId],
                ['apikey' => $apiKey]
            );
        }
    }

    /**
     * Resolves the best region to use:
     * - prefers $preferred if it has a configured key
     * - otherwise falls back to the first configured region
     *
     * @throws \Exception if no regions are configured
     */
    public static function resolve(string $preferred, array $configured): string
    {
        if (!empty($preferred) && isset($configured[$preferred])) {
            return $preferred;
        }

        if (empty($configured)) {
            throw new \Exception('No region API keys configured. Please configure them in Settings.');
        }

        reset($configured);
        return (string) key($configured);
    }

    /**
     * Returns the API key for a region.
     *
     * First tries an exact region match; if none is found falls back to the
     * first available key in the table (Leaseweb keys are account-wide, so
     * any configured key works regardless of region).
     *
     * @throws \Exception if no key is configured at all
     */
    public static function apiKey(string $region): string
    {
        // 1. Exact match
        $row = Capsule::table('mod_wmleasewebcloud')
            ->where('region', $region)
            ->whereNotNull('apikey')
            ->where('apikey', '!=', '')
            ->first();

        // 2. Any configured key (account-wide fallback)
        if (!$row) {
            $row = Capsule::table('mod_wmleasewebcloud')
                ->whereNotNull('apikey')
                ->where('apikey', '!=', '')
                ->first();
        }

        $key = htmlspecialchars_decode(trim($row->apikey ?? ''));

        if (empty($key)) {
            throw new \Exception(
                "No Leaseweb API key configured. " .
                "Please add a key in Addons → Leaseweb Public Cloud → Settings."
            );
        }

        return $key;
    }

    /**
     * Builds and returns a configured PublicCloudClient for the given region.
     *
     * @throws \Exception if no key is found
     */
    public static function client(string $region): \LeaseWebCloud\PublicCloudClient
    {
        return new \LeaseWebCloud\PublicCloudClient(self::apiKey($region));
    }
}
