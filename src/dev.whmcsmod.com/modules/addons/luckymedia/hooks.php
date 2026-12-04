<?php

/**
 * Hook to modify email before sending.
 *
 * @param array $vars Variables passed to the hook.
 * @return array Modified merge fields.
 */
add_hook('EmailPreSend', 1, function ($vars) {
    $settings = \WHMCS\Database\Capsule::table('tbladdonmodules')->where('module', 'luckymedia')->get();
    $vars = [];
    foreach($settings as $setting) {
        $vars[$setting->setting] = $setting->value;
        ${$setting->setting} = $setting->value;
    }

    $mergeFields = [];
    $mergeFields[$vars['templateVariableName']] = $vars['appUrl'];
    return $mergeFields;
});

/**
 * Hook to add custom merge fields to email templates.
 *
 * @param array $vars Variables passed to the hook.
 * @return array Custom merge fields.
 */
add_hook('EmailTplMergeFields', 1, function ($vars) {
    $settings = \WHMCS\Database\Capsule::table('tbladdonmodules')->where('module', 'luckymedia')->get();
    $vars = [];
    foreach($settings as $setting) {
        $vars[$setting->setting] = $setting->value;
        ${$setting->setting} = $setting->value;
    }

    $mergeFields = [];
    $mergeFields[$vars['templateVariableName']] = "App URL";
    return $mergeFields;
});
