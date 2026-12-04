<?php
/* Smarty version 4.5.3, created on 2026-01-21 23:33:52
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/common/svg-icon.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69716260c501f1_22194596',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f07a92cf57d120cf2fbd5f33e4a8ec975de9b019' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/common/svg-icon.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69716260c501f1_22194596 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/overwrites/svg-icon.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/overwrites/svg-icon.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
} else { ?>
    <?php if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/assets/svg-icon/custom/".((string)$_smarty_tpl->tpl_vars['icon']->value).".tpl")) {?>
        <?php if ((isset($_smarty_tpl->tpl_vars['onDark']->value))) {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/assets/svg-icon/custom/".((string)$_smarty_tpl->tpl_vars['icon']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('onDark'=>$_smarty_tpl->tpl_vars['onDark']->value), 0, true);
?>
        <?php } else { ?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/assets/svg-icon/custom/".((string)$_smarty_tpl->tpl_vars['icon']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('onDark'=>false), 0, true);
?>
        <?php }?>
    <?php } elseif (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/assets/svg-icon/".((string)$_smarty_tpl->tpl_vars['icon']->value).".tpl")) {?>
        <?php if ((isset($_smarty_tpl->tpl_vars['onDark']->value))) {?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/assets/svg-icon/".((string)$_smarty_tpl->tpl_vars['icon']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('onDark'=>$_smarty_tpl->tpl_vars['onDark']->value), 0, true);
?>
        <?php } else { ?>
            <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/assets/svg-icon/".((string)$_smarty_tpl->tpl_vars['icon']->value).".tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('onDark'=>false), 0, true);
?>
        <?php }?>
    <?php }
}
}
}
