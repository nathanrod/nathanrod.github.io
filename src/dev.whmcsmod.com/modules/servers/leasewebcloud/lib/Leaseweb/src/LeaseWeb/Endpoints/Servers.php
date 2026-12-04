<?php
namespace LeaseWebCloud\Endpoints;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

/**
 * @deprecated Use \LeaseWebCloud\Endpoints\Instances instead.
 *
 * Kept as a backward-compatible alias so any code that directly
 * imports Servers still works without modification.
 */
class Servers extends Instances
{
    // Intentionally empty – all functionality inherited from Instances.
}
