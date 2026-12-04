<?php
/* Smarty version 4.5.3, created on 2026-01-23 05:50:29
  from '/var/www/dev.whmcsmod.com/templates/lagom2/supportticketsubmit-customfields.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69730c251f5371_58721400',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7c9674252fc0b5c55620f248accbcc3b7b2b3d85' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/supportticketsubmit-customfields.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69730c251f5371_58721400 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/dev.whmcsmod.com/vendor/smarty/smarty/libs/plugins/modifier.replace.php','function'=>'smarty_modifier_replace',),));
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/overwrites/supportticketsubmit-customfields.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/overwrites/supportticketsubmit-customfields.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>
    <?php if ($_smarty_tpl->tpl_vars['customfields']->value) {?>
        <div class="panel panel-default panel-form">
            <div class="panel-body">
                <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['customfields']->value, 'customfield');
$_smarty_tpl->tpl_vars['customfield']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['customfield']->value) {
$_smarty_tpl->tpl_vars['customfield']->do_else = false;
?>
                    <div class="form-group">
                        <?php if ($_smarty_tpl->tpl_vars['customfield']->value['type'] == 'tickbox') {?>
                            <label class="checkbox" for="customfield<?php echo $_smarty_tpl->tpl_vars['customfield']->value['id'];?>
">
                                <?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['customfield']->value['input'],'type="checkbox"','class="form-checkbox icheck-control" type="checkbox"');?>

                                <?php echo $_smarty_tpl->tpl_vars['customfield']->value['name'];
if ($_smarty_tpl->tpl_vars['customfield']->value['required']) {?>&nbsp;<?php echo $_smarty_tpl->tpl_vars['customfield']->value['required'];
}?>
                            </label>
                            <?php if ($_smarty_tpl->tpl_vars['customfield']->value['description']) {?>
                                <p class="help-block"><?php echo $_smarty_tpl->tpl_vars['customfield']->value['description'];?>
</p>
                            <?php }?>
                        <?php } else { ?>
                        <label class="control-label" for="customfield<?php echo $_smarty_tpl->tpl_vars['customfield']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['customfield']->value['name'];
if ($_smarty_tpl->tpl_vars['customfield']->value['required']) {?>&nbsp;<?php echo $_smarty_tpl->tpl_vars['customfield']->value['required'];
}?></label>
                            <?php if ($_smarty_tpl->tpl_vars['customfield']->value['type'] == "link") {?>
                                <div class="input-group">
                                    <?php echo smarty_modifier_replace(smarty_modifier_replace($_smarty_tpl->tpl_vars['customfield']->value['input'],"<a","<a class='input-group-addon'"),"www","<i class='ls ls-chain'></i>");?>

                                </div>
                            <?php } else { ?>
                                <?php echo $_smarty_tpl->tpl_vars['customfield']->value['input'];?>

                            <?php }?>
                            <?php if ($_smarty_tpl->tpl_vars['customfield']->value['description']) {?><span class="help-block"><?php echo $_smarty_tpl->tpl_vars['customfield']->value['description'];?>
</span><?php }?>
                        <?php }?>
                    </div>
                <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
            </div>
        </div>
    <?php }
}
}
}
