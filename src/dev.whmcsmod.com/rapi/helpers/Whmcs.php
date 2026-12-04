<?php

namespace Rapi\Helpers;

use WHMCS\Database\Capsule;
use Exception;

class Whmcs
{
    /**
     * Get servers for a specific user.
     *
     * @param int $uid
     * @return \Illuminate\Support\Collection
     */
    public static function getServers($uid)
    {
        try {
            return Capsule::table("tblhosting")
                ->join("tblservers", "tblservers.id", "=", "tblhosting.server")
                ->where("tblservers.type", "wmleaseweb")
                ->where("tblhosting.userid", $uid)
                ->where("tblhosting.domainstatus","Active")
                ->select("tblservers.accesshash","tblservers.hostname","tblservers.ipaddress")
                ->get();
        } catch (Exception $e) {
            // Log the error or handle it as needed
            return collect(['error' => $e->getMessage()]);
        }
    }

    /**
     * Get API key for a specific server ID.
     *
     * @param string $sid
     * @return string|null
     */
    public static function getApiKey($sid)
    {
        try {
            $server = Capsule::table("tblservers")
                ->where("accesshash", $sid)
                ->first();

            if (!$server) {
                throw new Exception("Server not found.");
            }

            $service = Capsule::table("tblhosting")
                ->where("server", $server->id)
                ->first();

            if (!$service) {
                throw new Exception("Service not found.");
            }

            $product = Capsule::table("tblproducts")
                ->where("id", $service->packageid)
                ->first();

            if (!$product) {
                throw new Exception("Product not found.");
            }

            $region = $product->configoption1;

            $apiKey = Capsule::table("tbladdonmodules")
                ->where("module", "wmleaseweb")
                ->where("setting", "lwkey_" . $region)
                ->first();

            if (!$apiKey) {
                throw new Exception("API key not found.");
            }

            return $apiKey->value;
        } catch (Exception $e) {
            // Log the error or handle it as needed
            return null;
        }
    }

    /**
     * Authenticate a user.
     *
     * @param string $username
     * @param string $password
     * @return array|bool
     */
    public static function auth($username = '', $password = '')
    {
        try {
            $command = "validatelogin";
            $values["email"] = $username;
            $values["password2"] = $password;
            $results = localAPI($command, $values);

            if ($results['result'] == 'success') {
                return $results;
            }

            return false;
        } catch (Exception $e) {
            // Log the error or handle it as needed
            return false;
        }
    }

    /**
     * Get allowed servers for a specific user.
     *
     * @param int $uid
     * @return array
     */
    public static function getAllowedServers($uid)
    {
        try {
            $servers = Capsule::table("tblhosting")
                ->join("tblservers", "tblservers.id", "=", "tblhosting.server")
                ->where("tblhosting.userid", $uid)
                ->where("tblhosting.domainstatus", "Active")
                ->get();

            return $servers->pluck('accesshash')->toArray();
        } catch (Exception $e) {
            // Log the error or handle it as needed
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get client ID by email.
     *
     * @param string $email
     * @return int|null
     */
    public static function getClientByEmail($email)
    {
        try {
            $client = Capsule::table("tblclients")
                ->where("email", $email)
                ->first();

            if (!$client) {
                throw new Exception("Client not found.");
            }

            return $client->id;
        } catch (Exception $e) {
            // Log the error or handle it as needed
            return null;
        }
    }
}
