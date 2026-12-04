<?php
/* Smarty version 4.5.3, created on 2026-01-21 21:06:21
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/common/language-chooser-dropdown.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69713fcd870763_07188888',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3c6b681c6b9c662d68034311306d8976d67602b5' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/common/language-chooser-dropdown.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:./overwrites/language-chooser-dropdown.tpl' => 1,
  ),
),false)) {
function content_69713fcd870763_07188888 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/dev.whmcsmod.com/vendor/smarty/smarty/libs/plugins/modifier.explode.php','function'=>'smarty_modifier_explode',),1=>array('file'=>'/var/www/dev.whmcsmod.com/vendor/smarty/smarty/libs/plugins/modifier.replace.php','function'=>'smarty_modifier_replace',),));
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/overwrites/language-chooser-dropdown.tpl")) {?>
     <?php $_smarty_tpl->_subTemplateRender("file:./overwrites/language-chooser-dropdown.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, false);
} else { ?>
    <div class="dropdown-menu dropdown-language-search dropdown-lazy <?php if (($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['config']['isFullPage'] == "1" || $_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['name'] == "sidebar") && $_smarty_tpl->tpl_vars['type']->value == "login") {?>dropdown-menu-center<?php } else { ?> dropdown-menu-right<?php }?>" >
        <?php if (strstr($_smarty_tpl->tpl_vars['templatefile']->value,"modules/addons/LagomOrderForm")) {?>
            <?php if (strstr($_smarty_tpl->tpl_vars['currentpagelinkback']->value,"?")) {?>
                <?php $_smarty_tpl->_assignInScope('currentpagelinkback', rtrim($_smarty_tpl->tpl_vars['currentpagelinkback']->value,'&amp;'));?>
                <?php $_smarty_tpl->_assignInScope('divChar', "&amp;");?>
            <?php } else { ?>
                <?php $_smarty_tpl->_assignInScope('currentpagelinkback', rtrim($_smarty_tpl->tpl_vars['currentpagelinkback']->value,'?'));?>
                <?php $_smarty_tpl->_assignInScope('divChar', "?");?>
            <?php }?>
        <?php } elseif (strstr($_smarty_tpl->tpl_vars['currentUrl']->value,"?")) {?>
            <?php $_smarty_tpl->_assignInScope('currentpagelinkback', rtrim($_smarty_tpl->tpl_vars['currentpagelinkback']->value,'&amp;'));?>
            <?php $_smarty_tpl->_assignInScope('divChar', "&amp;");?>
        <?php } else { ?>
            <?php $_smarty_tpl->_assignInScope('currentpagelinkback', rtrim($_smarty_tpl->tpl_vars['currentpagelinkback']->value,'?'));?>
            <?php $_smarty_tpl->_assignInScope('divChar', "?");?>
        <?php }?>
        <input type="hidden" data-language-select-value value="<?php echo $_smarty_tpl->tpl_vars['activeLocale']->value['localisedName'];?>
">
        <input type="hidden" data-language-select-backlink value="<?php echo $_smarty_tpl->tpl_vars['currentpagelinkback']->value;
echo $_smarty_tpl->tpl_vars['divChar']->value;?>
">
        <input type="hidden" data-language-select-lang value="<?php echo $_smarty_tpl->tpl_vars['LANG']->value['upgradeService']['select'];?>
">
        <div class="dropdown-header input-group align-center">
            <i class="input-group-icon lm lm-search"></i>
            <input class="form-control" placeholder="<?php echo $_smarty_tpl->tpl_vars['LANG']->value['search'];?>
..." type="text" data-language-select-search>
        </div>
        <div class="nav-divider"></div>
        <div class="dropdown-menu-items has-scroll" data-language-select-list>
        <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['locales']->value, 'locale');
$_smarty_tpl->tpl_vars['locale']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['locale']->value) {
$_smarty_tpl->tpl_vars['locale']->do_else = false;
?>
            <div class="dropdown-menu-item <?php if ($_smarty_tpl->tpl_vars['activeLocale']->value['language'] == $_smarty_tpl->tpl_vars['locale']->value['language']) {?>active<?php }?>" data-value="<?php echo $_smarty_tpl->tpl_vars['locale']->value['language'];?>
" data-language="<?php echo $_smarty_tpl->tpl_vars['locale']->value['localisedName'];?>
">
                <?php if ($_smarty_tpl->tpl_vars['pageType']->value == "website" && strstr($_smarty_tpl->tpl_vars['currentpagelinkback']->value,"cmsid")) {?>
                    <?php $_smarty_tpl->_assignInScope('divChar', '');?>
                    <?php $_smarty_tpl->_assignInScope('url', smarty_modifier_explode("?",$_smarty_tpl->tpl_vars['currentpagelinkback']->value));?>
                    <?php $_smarty_tpl->_assignInScope('url2', smarty_modifier_explode("&amp;",$_smarty_tpl->tpl_vars['url']->value[1]));?>
                    <?php $_smarty_tpl->_assignInScope('stringToReplace', ((string)$_smarty_tpl->tpl_vars['url2']->value[0]));?>
                <?php } else { ?>
                    <?php $_smarty_tpl->_assignInScope('stringToReplace', '');?>
                <?php }?>
                <a href="<?php echo smarty_modifier_replace($_smarty_tpl->tpl_vars['currentpagelinkback']->value,$_smarty_tpl->tpl_vars['stringToReplace']->value,'');
echo $_smarty_tpl->tpl_vars['divChar']->value;?>
language=<?php echo $_smarty_tpl->tpl_vars['locale']->value['language'];?>
" rel="nofollow">
                    <span class="language-flag flag-<?php echo $_smarty_tpl->tpl_vars['locale']->value['language'];?>
">
                        <img class="lazyload hidden" data-src="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/templates/<?php echo $_smarty_tpl->tpl_vars['template']->value;?>
/assets/img/flags/<?php echo $_smarty_tpl->tpl_vars['locale']->value['language'];?>
.svg"/>
                    </span>
                    <span class="language-text"><?php echo $_smarty_tpl->tpl_vars['locale']->value['localisedName'];?>
</span>
                </a>
            </div>
        <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </div>
        <div class="dropdown-menu-item dropdown-menu-no-data">
            <span class="text-info text-large">
                <?php echo $_smarty_tpl->tpl_vars['LANG']->value['norecordsfound'];?>

            </span>
        </div>                  
    </div>
    <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['hover_triggered_submenu_expansion'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['addonSettings']['hover_triggered_submenu_expansion'] == "enabled" && (($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] != 'left-nav' && $_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] != 'left-nav-wide') || ((isset($_smarty_tpl->tpl_vars['navtype']->value)) && $_smarty_tpl->tpl_vars['navtype']->value == "secondary"))) {?>
        <div class="dropdown-menu-filler"></div>
    <?php }
}
}
}
