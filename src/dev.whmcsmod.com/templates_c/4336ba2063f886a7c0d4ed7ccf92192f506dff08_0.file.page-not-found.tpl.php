<?php
/* Smarty version 4.5.3, created on 2026-01-21 22:29:51
  from '/var/www/dev.whmcsmod.com/templates/lagom2/error/page-not-found.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_6971535fcd7693_45126402',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4336ba2063f886a7c0d4ed7ccf92192f506dff08' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/lagom2/error/page-not-found.tpl',
      1 => 1750931267,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6971535fcd7693_45126402 (Smarty_Internal_Template $_smarty_tpl) {
if ($_smarty_tpl->tpl_vars['activeDisplay']->value == "CMS" && $_smarty_tpl->tpl_vars['pageType']->value == "website" && file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/lagompage.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/lagompage.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
} elseif (file_exists("templates/".((string)$_smarty_tpl->tpl_vars['template']->value)."/error/overwrites/page-not-found.tpl")) {?>
    <?php $_smarty_tpl->_subTemplateRender(((string)$_smarty_tpl->tpl_vars['template']->value)."/error/overwrites/page-not-found.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), 0, true);
?>  
<?php } else { ?> 
    <div class="container">
        <span class="error-page-title"> 404  </span>
        <h2><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.404.subtitle"),$_smarty_tpl ) );?>
</h2> 
        <p><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.404.description"),$_smarty_tpl ) );?>
</p>
        <div class="error-page-actions"> 
            <a href="<?php echo $_smarty_tpl->tpl_vars['systemurl']->value;?>
" class="btn btn-primary btn-lg">
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.404.home"),$_smarty_tpl ) );?>

            </a>
            <a href="<?php echo $_smarty_tpl->tpl_vars['systemurl']->value;?>
submitticket.php" class="btn btn-primary-faded btn-lg">
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.404.submitTicket"),$_smarty_tpl ) );?>

            </a> 
        </div>
    </div>
<?php }
}
}
