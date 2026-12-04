<?php

namespace LeasewebCloud\Addon;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

/**
 * Lightweight template renderer.
 *
 * Templates are plain PHP files located in modules/addons/leasewebcloud/templates/.
 * They build output by appending to the $html variable.
 *
 * Usage:
 *   echo View::render('navigator', ['modulelink' => ..., 'lang' => ...]);
 *   echo View::render('servers',   ['servers' => ..., ...]);
 */
class View
{
    private static string $templateDir = '';

    public static function setTemplateDir(string $dir): void
    {
        self::$templateDir = rtrim($dir, '/');
    }

    /**
     * Renders a template and returns the accumulated $html string.
     *
     * @param string $template  Template name without .php
     * @param array  $data      Variables extracted into template scope
     */
    public static function render(string $template, array $data = []): string
    {
        $tplDir = self::$templateDir ?: dirname(__DIR__) . '/templates';
        $file   = $tplDir . '/' . $template . '.php';

        if (!file_exists($file)) {
            return "<div class='lwc-alert lwc-alert-danger'>Template not found: <code>" . htmlspecialchars($template) . "</code></div>";
        }

        // Make all data keys available as variables; pre-seed $html
        extract($data, EXTR_SKIP);
        $html = '';

        require $file;

        return $html;
    }

    /**
     * Renders multiple templates in sequence and concatenates their output.
     */
    public static function renderMany(array $templates, array $data = []): string
    {
        $out = '';
        foreach ($templates as $template) {
            $out .= self::render($template, $data);
        }
        return $out;
    }
}
