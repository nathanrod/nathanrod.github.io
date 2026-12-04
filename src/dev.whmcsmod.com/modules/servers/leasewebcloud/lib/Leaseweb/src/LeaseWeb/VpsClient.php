<?php
namespace LeaseWebCloud;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

/**
 * @deprecated Use \LeaseWebCloud\PublicCloudClient instead.
 *
 * This alias is kept for backward compatibility with any code that
 * still imports VpsClient directly. All logic now lives in PublicCloudClient.
 */
class VpsClient extends PublicCloudClient
{
    // Intentionally empty – all functionality is inherited from PublicCloudClient.
}
