<?php
use \RSThemes\Helpers\AddonHelper;
use \RSThemes\Helpers\EmailHelper;
add_hook('EmailPreSend', 1, function($vars) {
    if(\RSThemes\Helpers\AddonHelper::isExtensionEnabled('EmailStyle')) {
        return EmailHelper::sendMailHook($vars);
    }
});