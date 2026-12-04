<?php

namespace WHMCS\Module\Addon\Leaseweb\Cloud\Admin;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

/**
 * Routes incoming addon actions to the appropriate Controller method.
 */
class AdminDispatcher
{
    /**
     * Dispatches the action and returns the rendered HTML string.
     *
     * @param string $action
     * @param array  $vars
     *
     * @return string
     */
    public function dispatch(string $action, array $vars): string
    {
        if (empty($action)) {
            $action = 'index';
        }

        $controller = new Controller();

        if (is_callable([$controller, $action])) {
            return (string) $controller->$action($vars);
        }

        return "<div class='lwc-alert lwc-alert-danger'>Invalid action: <code>" . htmlspecialchars($action) . "</code></div>";
    }
}
