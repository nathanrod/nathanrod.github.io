<?php
/* Smarty version 4.5.3, created on 2026-01-22 11:48:10
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/alert.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69720e7a666009_31305263',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6ae0639af133facb8e3979b7c5ffc8f49d00677c' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/alert.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69720e7a666009_31305263 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/alert.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/alert.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>
    <div class="alert alert-lagom alert-<?php if ($_smarty_tpl->tpl_vars['type']->value == "error") {?>danger<?php } elseif ($_smarty_tpl->tpl_vars['type']->value) {
echo $_smarty_tpl->tpl_vars['type']->value;
} else { ?>info<?php }
if ($_smarty_tpl->tpl_vars['textcenter']->value) {?> text-center<?php }
if ($_smarty_tpl->tpl_vars['hide']->value) {?> hidden<?php }
if ($_smarty_tpl->tpl_vars['additionalClasses']->value) {?> <?php echo $_smarty_tpl->tpl_vars['additionalClasses']->value;
}?>"<?php if ($_smarty_tpl->tpl_vars['idname']->value) {?> id="<?php echo $_smarty_tpl->tpl_vars['idname']->value;?>
"<?php }?>>
        <?php if ($_smarty_tpl->tpl_vars['icon']->value) {?>
            <span class="alert-icon ls <?php echo $_smarty_tpl->tpl_vars['icon']->value;?>
"></span> 
        <?php }?>
        <div class="alert-body">
            <?php if ($_smarty_tpl->tpl_vars['errorshtml']->value) {?>
                <strong><?php echo $_smarty_tpl->tpl_vars['LANG']->value['clientareaerrors'];?>
</strong>
                <ul>
                    <?php echo $_smarty_tpl->tpl_vars['errorshtml']->value;?>

                </ul>
            <?php } else { ?>
                <?php if ($_smarty_tpl->tpl_vars['title']->value) {?>
                    <h2><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h2>
                <?php }?>
                <?php echo $_smarty_tpl->tpl_vars['msg']->value;?>

            <?php }?>
        </div>
    </div>
<?php }
}
}
