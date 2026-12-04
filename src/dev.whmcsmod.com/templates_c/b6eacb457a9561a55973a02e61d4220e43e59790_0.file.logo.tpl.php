<?php
/* Smarty version 4.5.3, created on 2026-01-21 21:06:21
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/common/logo.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69713fcd7100f4_94240393',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b6eacb457a9561a55973a02e61d4220e43e59790' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/common/logo.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69713fcd7100f4_94240393 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/overwrites/logo.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/common/overwrites/logo.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>
      
      <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && !$_smarty_tpl->tpl_vars['footerLogo']->value && !$_smarty_tpl->tpl_vars['isTopNav']->value) {?>
       <?php if ($_smarty_tpl->tpl_vars['leftNavStyle']->value == 'default' && !$_smarty_tpl->tpl_vars['RSThemes']->value['styles']['vars']['futuristic']) {?>
           <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']) {?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']);?>
           <?php } else { ?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>
           <?php }?>
       <?php } else { ?>
           <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']) {?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']);?>
           <?php } elseif ($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']) {?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']);?>
           <?php } elseif ($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']) {?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?>
           <?php } elseif ($_smarty_tpl->tpl_vars['RSThemes']->value['logo']) {?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>
           <?php }?>
       <?php }?>
       
   <?php } elseif ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav-wide' && !$_smarty_tpl->tpl_vars['footerLogo']->value && !$_smarty_tpl->tpl_vars['isTopNav']->value) {?>
       <?php if ($_smarty_tpl->tpl_vars['leftNavStyle']->value == 'default' && !$_smarty_tpl->tpl_vars['RSThemes']->value['styles']['vars']['futuristic']) {?>
           <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>
       <?php } else { ?>   
           <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']) {?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?>
           <?php } else { ?>
               <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>     
           <?php }?>
       <?php }?>
       
   <?php } else { ?>
       <?php if ((((isset($_smarty_tpl->tpl_vars['RSThemes']->value['styles']['vars']['futuristic'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['styles']['vars']['futuristic'] && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']) || ($_smarty_tpl->tpl_vars['topNavStyle']->value != "default" && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']) && !$_smarty_tpl->tpl_vars['footerLogo']->value || ($_smarty_tpl->tpl_vars['extendedFooterStyle']->value != "default" && $_smarty_tpl->tpl_vars['extendedFooterStyle']->value != "gray" && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'] && $_smarty_tpl->tpl_vars['footerLogo']->value) || ((isset($_smarty_tpl->tpl_vars['LagomPromotionLogo']->value)) && $_smarty_tpl->tpl_vars['LagomPromotionLogo']->value == "dark" && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'])) && (!(isset($_smarty_tpl->tpl_vars['LagomPromotionLogo']->value)) || $_smarty_tpl->tpl_vars['LagomPromotionLogo']->value != "light")) {?>
           <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?> 
       <?php } elseif ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo']))) {?>
           <?php $_smarty_tpl->_assignInScope('logoVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>
       <?php }?>
   <?php }?>
      <?php if (((isset($_smarty_tpl->tpl_vars['RSThemes']->value['styles']['vars']['futuristic'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['styles']['vars']['futuristic'] && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']) || ($_smarty_tpl->tpl_vars['topNavStyle']->value != "default" && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'] && (($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] != 'left-nav' && $_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] != 'left-nav-wide') || $_smarty_tpl->tpl_vars['isTopNav']->value))) {?>
       <?php $_smarty_tpl->_assignInScope('logoMobileVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?>
   <?php } elseif ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo']))) {?>
       <?php $_smarty_tpl->_assignInScope('logoMobileVersion', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>
   <?php }?>
   <?php if ((isset($_smarty_tpl->tpl_vars['RCLogo']->value)) && $_smarty_tpl->tpl_vars['RCLogo']->value) {?>
       <a class="<?php if ($_smarty_tpl->tpl_vars['customClass']->value) {
echo $_smarty_tpl->tpl_vars['customClass']->value;?>
 <?php }
if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['vars']['type'] == "condensed" && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?>visible-xs visible-sm visible-md<?php }?> logo" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>"><img src="<?php echo $_smarty_tpl->tpl_vars['RCLogo']->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
"></a>
   <?php } elseif ((isset($_smarty_tpl->tpl_vars['MBLogo']->value)) && $_smarty_tpl->tpl_vars['MBLogo']->value) {?>
       <a class="<?php if ($_smarty_tpl->tpl_vars['customClass']->value) {
echo $_smarty_tpl->tpl_vars['customClass']->value;?>
 <?php }
if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['vars']['type'] == "condensed" && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?>visible-xs visible-sm visible-md<?php }?> logo" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>"><img src="<?php echo $_smarty_tpl->tpl_vars['MBLogo']->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
"></a>
   <?php } elseif ((isset($_smarty_tpl->tpl_vars['logoVersion']->value)) && $_smarty_tpl->tpl_vars['logoVersion']->value) {?>
       <?php if ($_smarty_tpl->tpl_vars['display_mode_switcher']->value['enabled'] && $_smarty_tpl->tpl_vars['RSThemes']->value['styles']['name'] != "futuristic") {?>
                            <?php if (($_smarty_tpl->tpl_vars['footerLogo']->value && $_smarty_tpl->tpl_vars['display_mode_switcher']->value['dark'] && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']) && (!(isset($_smarty_tpl->tpl_vars['LagomPromotionLogo']->value)) || $_smarty_tpl->tpl_vars['LagomPromotionLogo']->value != "light")) {?>
                        <?php $_smarty_tpl->_assignInScope('darkModeSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?>
                <?php } elseif ($_smarty_tpl->tpl_vars['footerLogo']->value && $_smarty_tpl->tpl_vars['display_mode_switcher']->value['dark'] && $_smarty_tpl->tpl_vars['RSThemes']->value['logo']) {?>
                        <?php $_smarty_tpl->_assignInScope('darkModeSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>
                <?php } else { ?>
                    <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']))) {?>
                        <?php $_smarty_tpl->_assignInScope('darkModeSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']);?>
                    <?php } elseif ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']))) {?>
                        <?php $_smarty_tpl->_assignInScope('darkModeSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']);?>
                    <?php } elseif ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'])) && (!(isset($_smarty_tpl->tpl_vars['LagomPromotionLogo']->value)) || $_smarty_tpl->tpl_vars['LagomPromotionLogo']->value != "light")) {?>
                        <?php $_smarty_tpl->_assignInScope('darkModeSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?>
                    <?php } else { ?>
                        <?php $_smarty_tpl->_assignInScope('darkModeSrc', $_smarty_tpl->tpl_vars['logoVersion']->value);?>
                    <?php }?>
                <?php }?>
                            <?php if (($_smarty_tpl->tpl_vars['footerLogo']->value && $_smarty_tpl->tpl_vars['display_mode_switcher']->value['dark'] && $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']) && (!(isset($_smarty_tpl->tpl_vars['LagomPromotionLogo']->value)) || $_smarty_tpl->tpl_vars['LagomPromotionLogo']->value != "light")) {?>
                    <?php $_smarty_tpl->_assignInScope('darkModeStartSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?>
                <?php } elseif ($_smarty_tpl->tpl_vars['footerLogo']->value && $_smarty_tpl->tpl_vars['display_mode_switcher']->value['dark'] && $_smarty_tpl->tpl_vars['RSThemes']->value['logo']) {?>
                    <?php $_smarty_tpl->_assignInScope('darkModeStartSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logo']);?>
                <?php } else { ?>
                    <?php if ($_smarty_tpl->tpl_vars['display_mode_switcher']->value['dark'] && ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'])) || (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse'])))) {?>
                        <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']))) {?>
                            <?php $_smarty_tpl->_assignInScope('darkModeStartSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']);?>
                        <?php } elseif ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']))) {?>
                            <?php $_smarty_tpl->_assignInScope('darkModeStartSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']);?>
                        <?php } elseif ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'])) && (!(isset($_smarty_tpl->tpl_vars['LagomPromotionLogo']->value)) || $_smarty_tpl->tpl_vars['LagomPromotionLogo']->value != "light")) {?>
                            <?php $_smarty_tpl->_assignInScope('darkModeStartSrc', $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']);?>
                        <?php } else { ?>
                            <?php $_smarty_tpl->_assignInScope('darkModeStartSrc', $_smarty_tpl->tpl_vars['logoVersion']->value);?>
                        <?php }?>
                    <?php } else { ?>
                        <?php $_smarty_tpl->_assignInScope('darkModeStartSrc', $_smarty_tpl->tpl_vars['logoVersion']->value);?>
                    <?php }?>
                <?php }?>
            <a class="<?php if ($_smarty_tpl->tpl_vars['customClass']->value) {
echo $_smarty_tpl->tpl_vars['customClass']->value;
}?> logo <?php if ($_smarty_tpl->tpl_vars['logoMobileVersion']->value && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?> hidden-sm hidden-xs hidden-md<?php }?>" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>" logo-light-mode="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
echo $_smarty_tpl->tpl_vars['logoVersion']->value;?>
" logo-dark-mode="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
echo $_smarty_tpl->tpl_vars['darkModeSrc']->value;?>
">
                <img class="logo-img" title="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" src="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
echo $_smarty_tpl->tpl_vars['darkModeStartSrc']->value;?>
">
            </a>
            <?php if ($_smarty_tpl->tpl_vars['logoMobileVersion']->value && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?>
                <a class="logo visible-xs visible-sm visible-md" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>" logo-light-mode="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
echo $_smarty_tpl->tpl_vars['logoVersion']->value;?>
" logo-dark-mode="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']))) {
echo $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse'];
} elseif ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']))) {
echo $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'];
} else {
echo $_smarty_tpl->tpl_vars['logoVersion']->value;
}?>">
                    <img class="logo-img" title="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" src="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
if ($_smarty_tpl->tpl_vars['display_mode_switcher']->value['dark'] && ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'])) || (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse'])))) {
if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse']))) {
echo $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquareInverse'];
} elseif ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['templateLayout'] == 'left-nav' && (isset($_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare']))) {
echo $_smarty_tpl->tpl_vars['RSThemes']->value['logoSquare'];
} elseif ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse']))) {
echo $_smarty_tpl->tpl_vars['RSThemes']->value['logo_inverse'];
} else {
echo $_smarty_tpl->tpl_vars['logoVersion']->value;
}
} else {
echo $_smarty_tpl->tpl_vars['logoVersion']->value;
}?>">
                </a>
            <?php }?>
       <?php } else { ?>
           <a class="<?php if ($_smarty_tpl->tpl_vars['customClass']->value) {
echo $_smarty_tpl->tpl_vars['customClass']->value;?>
 <?php }?>logo<?php if ($_smarty_tpl->tpl_vars['logoMobileVersion']->value && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?> hidden-sm hidden-xs hidden-md<?php }?>" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>"><img src="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
echo $_smarty_tpl->tpl_vars['logoVersion']->value;?>
" title="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
"/></a>
           <?php if ($_smarty_tpl->tpl_vars['logoMobileVersion']->value && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?>
               <a class="logo visible-xs visible-sm visible-md" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>"><img src="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;
echo $_smarty_tpl->tpl_vars['logoMobileVersion']->value;?>
" title="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
"/></a>
           <?php }?>
       <?php }?>
   <?php } elseif ($_smarty_tpl->tpl_vars['assetLogoPath']->value) {?>
       <a class="<?php if ($_smarty_tpl->tpl_vars['customClass']->value) {
echo $_smarty_tpl->tpl_vars['customClass']->value;?>
 <?php }?>logo <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['vars']['type'] == "condensed" && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?>visible-xs visible-sm visible-md<?php }?>" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>"><img src="<?php echo $_smarty_tpl->tpl_vars['assetLogoPath']->value;?>
" title="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
" alt="<?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
"/></a>
   <?php } else { ?>
       <a class="<?php if ($_smarty_tpl->tpl_vars['customClass']->value) {
echo $_smarty_tpl->tpl_vars['customClass']->value;?>
 <?php }?>logo logo-text <?php if ($_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['vars']['type'] == "condensed" && !$_smarty_tpl->tpl_vars['ignoreMobileVersion']->value) {?>visible-xs visible-sm visible-md<?php }?>" href="<?php if ($_smarty_tpl->tpl_vars['lagom_logo_url']->value) {
echo $_smarty_tpl->tpl_vars['lagom_logo_url']->value;
} else {
echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/index.php<?php }?>"><?php echo $_smarty_tpl->tpl_vars['companyname']->value;?>
</a>
   <?php }
}
}
}
