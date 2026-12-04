<?php
/* Smarty version 4.5.3, created on 2026-01-21 22:29:50
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/login/language-chooser.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6971535edb9a30_38443245',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e1b0d719329e03d632473e7228f302196315924a' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/login/language-chooser.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6971535edb9a30_38443245 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/login/overwrites/language-chooser.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/login/overwrites/language-chooser.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>
    <?php if ($_smarty_tpl->tpl_vars['languagechangeenabled']->value && count($_smarty_tpl->tpl_vars['locales']->value) > 1 && ($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['config']['isFullPage'] == '1' || $_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['optionvars']['isFullPage'] == '1')) {?>
        <?php if ($_smarty_tpl->tpl_vars['type']->value == "login" || $_smarty_tpl->tpl_vars['templatefile']->value == "two-factor-new-backup-code") {?>
            <div class="login-language dropdown dropup language" data-language-select>
                <span><?php echo $_smarty_tpl->tpl_vars['LANG']->value['language'];?>
:&nbsp;</span>
                <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                    <?php echo $_smarty_tpl->tpl_vars['activeLocale']->value['localisedName'];?>

                    <b class="ls ls-caret"></b>
                </a>
                <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/language-chooser-dropdown.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>
            </div>
        <?php } else { ?>
            <li class="dropdown language" data-language-select>
                <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                    <?php echo $_smarty_tpl->tpl_vars['activeLocale']->value['localisedName'];?>

                    <b class="ls ls-caret"></b>
                </a>
                <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/language-chooser-dropdown.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>                
            </li>
        <?php }?>
    <?php }
}
}
}
