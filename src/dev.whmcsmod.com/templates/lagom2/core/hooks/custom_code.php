<?php
use \RSThemes\Extensions\CustomCodeExtension;
add_hook('ClientAreaHeaderOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ClientAreaHeaderOutput",$vars);
});
add_hook('ClientAreaHeadOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ClientAreaHeadOutput",$vars);
});
add_hook('ClientAreaFooterOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ClientAreaFooterOutput",$vars);
});
add_hook('ClientAreaProductDetailsOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ClientAreaProductDetailsOutput",$vars);
});
add_hook('ShoppingCartCheckoutOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ShoppingCartCheckoutOutput",$vars);
});
add_hook('ShoppingCartViewCartOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ShoppingCartViewCartOutput",$vars);
});
add_hook('ShoppingCartConfigureProductAddonsOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ShoppingCartConfigureProductAddonsOutput",$vars);
});
add_hook('ClientAreaDomainDetailsOutput', 2, function($vars) {
    return CustomCodeExtension::getCustomCode(\Auth::user() ,"ClientAreaDomainDetailsOutput",$vars);
});