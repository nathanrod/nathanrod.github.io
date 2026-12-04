<?php

add_hook('ClientAreaSecondaryNavbar', 1, function($vars) {
    $secondaryNavbar = Menu::secondaryNavbar();

    if ($secondaryNavbar && !is_null($secondaryNavbar->getChild('Account'))) {
        $accountNavbar = $secondaryNavbar->getChild('Account');
        if ($accountNavbar && !is_null($accountNavbar->getChild('smsCenter'))) {
            $accountNavbar->getChild('smsCenter')->setOrder(1300)->setIcon('fas fa-test ls ls-smartphone');
        }
    }
});