<?php
/* Smarty version 4.5.3, created on 2026-03-05 20:59:52
  from '/var/www/dev.whmcsmod.com/templates/twenty-one/error/rate-limit-exceeded.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69a9eec80c2b21_57341584',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2ba4371f5eb37aaff64a51ba5d84d5709dc3efe6' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/templates/twenty-one/error/rate-limit-exceeded.tpl',
      1 => 1769029055,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a9eec80c2b21_57341584 (Smarty_Internal_Template $_smarty_tpl) {
?><div class="container">
    <div class="text-center p-5">

        <i class="fas fa-exclamation-circle display-1 font-weight-bold text-primary"></i>
        <h1 class="display-1 font-weight-bold text-primary line-height-reduced mb-5">
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.rateLimitExceeded.title"),$_smarty_tpl ) );?>

        </h1>
        <h3><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.rateLimitExceeded.subtitle"),$_smarty_tpl ) );?>
</h3>
        <p><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.rateLimitExceeded.description"),$_smarty_tpl ) );?>
</p>

        <div class="buttons">
            <a href="<?php echo $_smarty_tpl->tpl_vars['systemurl']->value;?>
" class="btn btn-primary px-4">
                <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['lang'][0], array( array('key'=>"errorPage.rateLimitExceeded.home"),$_smarty_tpl ) );?>

            </a>
        </div>

    </div>
</div>
<?php }
}
