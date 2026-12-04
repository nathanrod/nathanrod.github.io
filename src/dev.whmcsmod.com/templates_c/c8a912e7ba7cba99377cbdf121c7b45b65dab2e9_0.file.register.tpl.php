<?php
/* Smarty version 4.5.3, created on 2026-01-22 11:48:10
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/login/register.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69720e7a5ef001_83438800',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c8a912e7ba7cba99377cbdf121c7b45b65dab2e9' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/login/register.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69720e7a5ef001_83438800 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/login/overwrites/register.tpl")) {?>
     <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/login/overwrites/register.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/layouts-vars.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
    <div class="login login-lg">   
        <?php if (($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['config']['showLogo'] == '1' || $_smarty_tpl->tpl_vars['showLogo']->value)) {?> 
        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/login/logo.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
        <?php }?>
        <div class="login-wrapper">
            <div class="login-body register" id="registration">                
                <h1 class="login-title"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['register'];?>
</h1>
                <?php if ($_smarty_tpl->tpl_vars['skipAppNav']->value && $_smarty_tpl->tpl_vars['lagomClientAlerts']->value->default) {?>                    
                    <div class="custom-alerts">
                        <?php echo $_smarty_tpl->tpl_vars['lagomClientAlerts']->value->default;?>

                    </div>
                <?php }?>
                <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/login/register-form.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
            </div> 
            <div class="login-footer">
                <div class="text-center text-light"><?php echo $_smarty_tpl->tpl_vars['rslang']->value->trans('login.already_registered');?>
 <a href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/login.php"><?php echo $_smarty_tpl->tpl_vars['rslang']->value->trans('login.sign_in');?>
</a> <span class="text-lowercase"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['remoteAuthn']['titleOr'];?>
</span> <a href="<?php echo routePath('password-reset-begin');?>
"><?php echo $_smarty_tpl->tpl_vars['rslang']->value->trans('login.reset_password');?>
</a></div>
            </div>
        </div>
        <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/login/language-chooser.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('type'=>"login"), 0, true);
?>   
    </div>
<?php }
}
}
