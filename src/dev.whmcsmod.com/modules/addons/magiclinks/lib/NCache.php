<?php

namespace MagicLinks\Api\Libs;

require_once dirname(__FILE__) . '/../vendor/autoload.php';

use Nette\Caching\Cache;
use Nette\Caching\Storages\SQLiteStorage;

/**
 * Class NCache
 * 
 * A simple caching class that stores text data  with an expiration time.
 */
class NCache {
    private  Cache $cache;

    /**
     * NCache constructor.
     * Initializes the cache with SQLite storage.
     */
    public function __construct() {
        $storage = new SQLiteStorage(__DIR__ . '/../cache/cache.sdb');
        $this->cache = new  Cache($storage, 'magiclinks');
    }

    /**
     * Sets a cache entry with the given key and text.
     * 
     * @param string $key The cache key.
     * @param string $text The text to cache.
     * @return mixed The cached value.
     */
    public function setCache(string $key,string $text) {
        $value = $this->cache->load($key, function () use ($key,$text) {
	        return $text;
        }, [Cache::Expire => '60 minutes']);
        return $value;
    }

    /**
     * Gets a cache entry by key.
     * 
     * @param string $key The cache key.
     * @return mixed The cached value or null if not found.
     */
    public function getCache($key) {
         return $this->cache->load($key);
     }

}
