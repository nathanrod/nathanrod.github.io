<?php
/* Smarty version 4.5.3, created on 2026-02-28 21:56:00
  from '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/error.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69a364703c3237_18597432',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ffadf64accdec3bf77f749c0700c79913a0a4a81' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/error.tpl',
      1 => 1772315638,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a364703c3237_18597432 (Smarty_Internal_Template $_smarty_tpl) {
?><link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">
<div class="lw-wrap">
  <div class="lw-alert lw-alert-danger">
    <i class="fa fa-exclamation-circle"></i>
    <span><?php echo $_smarty_tpl->tpl_vars['usefulErrorHelper']->value;?>
</span>
  </div>
</div>

<?php }
}
