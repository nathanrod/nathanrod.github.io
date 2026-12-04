<?php
/* Smarty version 4.5.3, created on 2026-01-21 21:06:21
  from '/var/www/dev.whmcsmod.com/templates/lagom2/includes/pageheader.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69713fcd7f51b2_20554896',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7c718f0cc66da54d2f0fc5699004c392ec9ec7c5' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/includes/pageheader.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69713fcd7f51b2_20554896 (Smarty_Internal_Template $_smarty_tpl) {
if (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/pageheader.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/overwrites/pageheader.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?>
    <?php if ($_smarty_tpl->tpl_vars['RSheadercenter']->value) {?>
        <div class="main-header-top">
            <h1 class="main-header-title">
            <?php if ($_smarty_tpl->tpl_vars['desc']->value) {?>
                <span class="text-lighter text-small"><?php echo $_smarty_tpl->tpl_vars['desc']->value;?>
</span>
                <br />
            <?php }?>
                <?php echo $_smarty_tpl->tpl_vars['title']->value;?>

            </h1>
            <?php if ($_smarty_tpl->tpl_vars['showbreadcrumb']->value) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/breadcrumb.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}?>
        </div>
    <?php } else { ?>
        <?php if ($_smarty_tpl->tpl_vars['RSheadersearch']->value) {?>
            <div class="main-header-top">
                <h1 class="main-header-title"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
                <div class="search-group">
                    <div class="search-field">
                        <input type="text" id="table-search" class="form-control" placeholder="<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableentersearchterm'];?>
">  
                        <div class="search-field-icon"><i class="lm lm-search"></i></div>                
                    </div>
                    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == 'clientareaproducts') {?>
                        <a class="btn btn-primary-faded" href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/cart.php"><i class="ls ls-plus"></i><?php echo $_smarty_tpl->tpl_vars['rslang']->value->trans('generals.add_new');?>
</a>
                    <?php }?>
                    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "clientareadomains") {?>
                        <a class="btn btn-primary-faded" href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/cart.php?a=add&domain=register.php"><i class="ls ls-plus"></i><?php echo $_smarty_tpl->tpl_vars['rslang']->value->trans('generals.add_new');?>
</a>
                    <?php }?>
                    <?php if ($_smarty_tpl->tpl_vars['templatefile']->value == "supportticketslist" && $_smarty_tpl->tpl_vars['RSThemes']->value['layouts']['vars']['type'] == 'navbar-left') {?>
                        <a class="btn btn-primary-faded" href="<?php echo $_smarty_tpl->tpl_vars['WEB_ROOT']->value;?>
/submitticket.php"><?php echo $_smarty_tpl->tpl_vars['LANG']->value['navopenticket'];?>
</a>
                    <?php }?>   
                </div>
            </div>
        <?php } elseif ($_smarty_tpl->tpl_vars['RSheaderRenewalSearch']->value) {?>
            <div class="main-header-top">
                <h1 class="main-header-title"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
                <div class="search-group">
                    <div class="search-field">                
                        <input type="text" <?php if ((isset($_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['optionvars']['renewalContent'])) && $_smarty_tpl->tpl_vars['RSThemes']->value['pages'][$_smarty_tpl->tpl_vars['templatefile']->value]['optionvars']['renewalContent'] == 'table') {?>id="table-search"<?php } else { ?>id="domainRenewalFilter"<?php }?> class="form-control" placeholder="<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableentersearchterm'];?>
">
                       <div class="search-field-icon"><i class="lm lm-search"></i></div>     
                    </div>

                </div>
            </div>
        <?php } elseif ($_smarty_tpl->tpl_vars['RSheaderServicesRenewalSearch']->value) {?>
            <div class="main-header-top">
                <h1 class="main-header-title"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
                <div class="search-group">
                    <div class="search-field">                
                        <input type="text" id="serviceRenewalFilter" class="form-control" placeholder="<?php echo $_smarty_tpl->tpl_vars['LANG']->value['tableentersearchterm'];?>
">
                       <div class="search-field-icon"><i class="lm lm-search"></i></div>     
                    </div>
                </div>
            </div>
        <?php } elseif ($_smarty_tpl->tpl_vars['RSheaderCustomButton']->value || $_smarty_tpl->tpl_vars['RSheaderCustomSearch']->value) {?>
             <div class="main-header-top">
                <h1 class="main-header-title"><?php echo $_smarty_tpl->tpl_vars['title']->value;?>
</h1>
                <div class="search-group">
                    <?php if ($_smarty_tpl->tpl_vars['RSheaderCustomSearch']->value) {?>  
                        <div class="search-field">
                            <?php echo $_smarty_tpl->tpl_vars['RSheaderCustomSearch']->value;?>

                            <div class="search-field-icon"><i class="lm lm-search"></i></div>                
                        </div>
                    <?php }?>
                    <?php if ($_smarty_tpl->tpl_vars['RSheaderCustomButton']->value) {?>
                        <?php echo $_smarty_tpl->tpl_vars['RSheaderCustomButton']->value;?>

                    <?php }?>    
                </div>
            </div>
        <?php } elseif ($_smarty_tpl->tpl_vars['templatefile']->value == "products") {?>
            <h1 class="main-header-title">
                <?php echo $_smarty_tpl->tpl_vars['title']->value;?>

            </h1>
            <?php if ($_smarty_tpl->tpl_vars['productGroup']->value['tagline']) {?>
                <p><?php echo $_smarty_tpl->tpl_vars['productGroup']->value['tagline'];?>
</p>
            <?php }?>
        <?php } elseif ($_smarty_tpl->tpl_vars['templatefile']->value == "knowledgebasearticle") {?>
            <h1 class="main-header-title">
                <?php echo $_smarty_tpl->tpl_vars['kbarticle']->value['title'];?>

            </h1>
        <?php } else { ?>
            <h1 class="main-header-title">
                <?php echo $_smarty_tpl->tpl_vars['title']->value;?>

            </h1>
        <?php }?>
        <?php if ($_smarty_tpl->tpl_vars['showbreadcrumb']->value || $_smarty_tpl->tpl_vars['desc']->value) {?>
            <div class="main-header-bottom">
                <?php if ($_smarty_tpl->tpl_vars['showbreadcrumb']->value) {
$_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/includes/breadcrumb.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
}?>
            </div>
        <?php }?>
    <?php }
}
}
}
