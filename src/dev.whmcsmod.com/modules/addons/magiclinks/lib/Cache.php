<?php

namespace MagicLinks\Api\Libs;

use MagicLinks\Api\Helpers;

/**
 * Class TextCache
 * 
 * A simple caching class that stores text data in a file with an expiration time.
 */
class TextCache {
    /**
     * @var string $cacheFile The path to the cache file.
     */
    private $cacheFile;

    /**
     * @var int $expirationTime The expiration time for the cache in seconds.
     */
    private $expirationTime;

    /**
     * TextCache constructor.
     * 
     * @param string $filename The name of the cache file.
     * @param int $expiry The expiration time for the cache in seconds.
     */
    public function __construct($filename = 'data', $expiry = 3600) {
        $this->cacheFile = __DIR__ . '/../cache/' . $filename;
        $this->expirationTime = $expiry;
    }

    /**
     * Set the cache with the given text.
     * 
     * @param string $text The text to be cached.
     * @return void
     */
    public function setCache($text) {
        $data = json_encode([
            'timestamp' => time(),
            'content' => $text
        ]);
        file_put_contents($this->cacheFile, $data);
    }

    /**
     * Get the cached text if it exists and is not expired.
     * 
     * @return string|false The cached text or false if the cache does not exist or is expired.
     */
    public function getCache() {
        if (!file_exists($this->cacheFile)) {
            return false;
        }

        $data = json_decode(file_get_contents($this->cacheFile), true);
        if (!$data || (time() - $data['timestamp']) > $this->expirationTime) {
            return false;
        }
        
        return $data['content'];
    }
}
