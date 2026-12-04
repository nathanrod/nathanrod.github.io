<?php
/* Smarty version 4.5.3, created on 2026-01-21 22:29:50
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/captcha.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6971535ed82b71_64851662',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b9efedac678cb421db0aac02ddfe29feca249b2c' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/captcha.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6971535ed82b71_64851662 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/captcha.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/captcha.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>     
    <?php if ($_smarty_tpl->tpl_vars['captcha']->value->isEnabled() && $_smarty_tpl->tpl_vars['captcha']->value->isEnabledForForm($_smarty_tpl->tpl_vars['captchaForm']->value)) {?>
        <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "viewcart" && !in_array($_smarty_tpl->tpl_vars['captcha']->value,array('invisible')) && !in_array($_smarty_tpl->tpl_vars['captcha']->value,array('recaptchav3')) && !in_array($_smarty_tpl->tpl_vars['captcha']->value,array('hcaptcha-invisible'))) {?>
            <div class="section">
                <div class="panel panel-default panel-form">
                    <div class="panel-body">
        <?php }?>
        <?php if ($_smarty_tpl->tpl_vars['captcha']->value->recaptcha->isEnabled() && !$_smarty_tpl->tpl_vars['captcha']->value->recaptcha->isInvisible()) {?>
            <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "homepage") {?>
                <div class="domain-search-captcha">
            <?php }?>    
            <div id="google-recaptcha-domainchecker" class="recaptcha-container center-block <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "contact") {?> d-flex justify-center<?php }?>"></div>
            <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "contact") {?>
                <div class="form-actions d-flex justify-center"><button type="submit" class="btn btn-primary <?php echo $_smarty_tpl->tpl_vars['captcha']->value->getButtonClass($_smarty_tpl->tpl_vars['captchaForm']->value);?>
"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['contactsend'];?>
</button></div>
            <?php }?>
            <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "homepage") {?>
                </div>
            <?php }?>
        <?php } elseif (!$_smarty_tpl->tpl_vars['captcha']->value->recaptcha->isEnabled()) {?>
            <div class="<?php if ($_smarty_tpl->tpl_vars['templatefile']->value != 'clientregister' && $_smarty_tpl->tpl_vars['templatefile']->value != 'contact') {?>text-center<?php }?> captcha captcha-centered m-a form-group" id="captchaContainer">
                <div id="default-captcha-domainchecker" class="<?php if ($_smarty_tpl->tpl_vars['filename']->value == 'domainchecker') {?>input-group input-group-box <?php }
if ($_smarty_tpl->tpl_vars['templatefile']->value != 'contact') {?>text-center<?php } else { ?>section<?php }?>">
                    <div class="captchatext text-light"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"captchaverify"),$_smarty_tpl ) );?>
</div>
                    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "contact") {?>
                        <div class="d-flex space-between flex-nowrap">
                    <?php }?>
                    <div class="captchaimage input-group <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "login" || $_smarty_tpl->tpl_vars['templatefile']->value == "password-reset-container") {?>w-100<?php }?>">
                        <div class="input-group-addon">
                             <img id="inputCaptchaImage" data-src="<?php echo $_smarty_tpl->tpl_vars['systemurl']->value;?>
includes/verifyimage.php" src="<?php echo $_smarty_tpl->tpl_vars['systemurl']->value;?>
includes/verifyimage.php" align="middle" />
                        </div>
                        <input id="inputCaptcha" type="text" name="code" maxlength="6" class="form-control" data-toggle="tooltip" data-placement="top" data-trigger="manual" title="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>'orderForm.required'),$_smarty_tpl ) );?>
"/>
                    </div>
                    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "contact") {?>
                        <button type="submit" class="btn btn-primary <?php echo $_smarty_tpl->tpl_vars['captcha']->value->getButtonClass($_smarty_tpl->tpl_vars['captchaForm']->value);?>
"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['contactsend'];?>
</button>  
                        </div>
                    <?php }?>
                </div>    
            </div>
            <div class="clearfix"></div>
        <?php }?>
        <?php if (in_array($_smarty_tpl->tpl_vars['captcha']->value,array('invisible'))) {?>
            
                <style class="section">
                    #divDynamicRecaptcha[data-size="invisible"] + .tooltip{
                        display: none!important;
                    }
                </style>
            
        <?php }?>
        <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "viewcart" && !in_array($_smarty_tpl->tpl_vars['captcha']->value,array('invisible')) && !in_array($_smarty_tpl->tpl_vars['captcha']->value,array('recaptchav3')) && !in_array($_smarty_tpl->tpl_vars['captcha']->value,array('hcaptcha-invisible'))) {?>
            		</div>
                </div>
            </div>
        <?php }?>
    <?php }
}?>    <?php }
}
