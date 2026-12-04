<?php
/* Smarty version 4.5.3, created on 2026-01-21 21:06:21
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/menu/mainmenu.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69713fcd7d6a06_89432122',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4e8bfb257b1e894c45bdefd7d14d0700c8093284' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/menu/mainmenu.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69713fcd7d6a06_89432122 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/menu/overwrites/mainmenu.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/menu/overwrites/mainmenu.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
} else { ?>
    <div class="app-nav-menu<?php if ($_smarty_tpl->tpl_vars['topNavStyle']->value) {?> app-nav-menu-<?php echo $_smarty_tpl->tpl_vars['topNavStyle']->value;
}?>" id="main-menu">
        <div class="container">
            <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['vars']['type'] == "condensed") {?>
                <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/logo.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('ignoreMobileVersion'=>"true"), 0, true);
?>
            <?php }?>
            <ul class="menu menu-primary <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['mobile_menu_style'] == 'dropdown') {?>menu-primary-mobile-dropdown<?php }?>" data-nav>
                <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('navbar'=>$_smarty_tpl->tpl_vars['primaryNavbar']->value,'navtype'=>"primary"), 0, true);
?>
            </ul>
        </div>
    </div>
<?php }
}
}
