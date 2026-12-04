<?php
/* Smarty version 4.5.3, created on 2026-01-21 21:52:38
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/sidebar/sidebar-promo.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69714aa61c90f2_23002935',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '426bea1ea00a3bbb8124a5cfceefa60178e20bde' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/sidebar/sidebar-promo.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69714aa61c90f2_23002935 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/sidebar/overwrites/sidebar-promo.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/sidebar/overwrites/sidebar-promo.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
} else { ?>
    <?php if ($_smarty_tpl->tpl_vars['RSMarketConnectServices']->value) {?>
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['RSMarketConnectServices']->value, 'addon_html', false, 'k', 'foo', array (
));
$_smarty_tpl->tpl_vars['addon_html']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['addon_html']->value) {
$_smarty_tpl->tpl_vars['addon_html']->do_else = false;
?>
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['addon_html']->value['settings']['promotion'], 'promotion', false, 'k', 'foo', array (
));
$_smarty_tpl->tpl_vars['promotion']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['k']->value => $_smarty_tpl->tpl_vars['promotion']->value) {
$_smarty_tpl->tpl_vars['promotion']->do_else = false;
?>
                <?php if ($_smarty_tpl->tpl_vars['k']->value == "product-list" && $_smarty_tpl->tpl_vars['promotion']->value) {?>
                    <?php $_smarty_tpl->_assignInScope('show_promo_prods', true);?>
                <?php }?>
                <?php if ($_smarty_tpl->tpl_vars['k']->value == "product-details" && $_smarty_tpl->tpl_vars['promotion']->value) {?>
                    <?php $_smarty_tpl->_assignInScope('show_promo_proddet', true);?>
                <?php }?>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    <?php }?>
    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == 'clientareaproducts') {?>
        <?php if ($_smarty_tpl->tpl_vars['promoSliderExtension']->value && $_smarty_tpl->tpl_vars['promoBannerStatus']->value == '1') {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/core/extensions/PromoBanners/promo-slide.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('setting'=>"product-list",'class'=>"promo-slider-xs"), 0, true);
?>
        <?php } elseif ($_smarty_tpl->tpl_vars['show_promo_prods']->value) {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/promo-slider/slider.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('setting'=>"product-list",'class'=>"promo-slider-xs"), 0, true);
?>
        <?php }?>
    <?php }?>
    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == 'clientareaproductdetails') {?>
        <?php if ($_smarty_tpl->tpl_vars['promoSliderExtension']->value && $_smarty_tpl->tpl_vars['promoBannerStatus']->value == '1') {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/core/extensions/PromoBanners/promo-slide.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('setting'=>"product-details",'class'=>"promo-slider-xs"), 0, true);
?>
        <?php } elseif ($_smarty_tpl->tpl_vars['show_promo_proddet']->value) {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/promo-slider/slider.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('setting'=>"product-details",'class'=>"promo-slider-xs"), 0, true);
?>
        <?php }?>
    <?php }?>
    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == 'clientareadomains') {?>
        <?php if ($_smarty_tpl->tpl_vars['promoSliderExtension']->value && $_smarty_tpl->tpl_vars['promoBannerStatus']->value == '1') {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/core/extensions/PromoBanners/promo-slide.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('setting'=>"domain-list",'class'=>"promo-slider-xs"), 0, true);
?>
        <?php }?>
    <?php }
}
}
}
