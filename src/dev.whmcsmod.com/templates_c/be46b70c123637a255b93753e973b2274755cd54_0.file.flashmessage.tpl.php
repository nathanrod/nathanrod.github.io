<?php
/* Smarty version 4.5.3, created on 2026-01-21 22:29:50
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/flashmessage.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6971535ed08019_66975086',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'be46b70c123637a255b93753e973b2274755cd54' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/flashmessage.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6971535ed08019_66975086 (Smarty_Internal_Template $_smarty_tpl) {
$_prefixVariable1 = get_flash_message();
$_smarty_tpl->_assignInScope('message', $_prefixVariable1);
if ($_prefixVariable1) {?>
    <div class="alert alert-lagom alert-<?php if ($_smarty_tpl->tpl_vars['message']->value['type'] == "error") {?>danger<?php } elseif ($_smarty_tpl->tpl_vars['message']->value['type'] == 'success') {?>success<?php } elseif ($_smarty_tpl->tpl_vars['message']->value['type'] == 'warning') {?>warning<?php } else { ?>info<?php }?>">
        <div class="alert-body">
            <?php echo $_smarty_tpl->tpl_vars['message']->value['text'];?>

        </div>
    </div>
<?php }
}
}
