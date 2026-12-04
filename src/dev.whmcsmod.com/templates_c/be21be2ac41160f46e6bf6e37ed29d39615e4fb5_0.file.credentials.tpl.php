<?php
/* Smarty version 4.5.3, created on 2026-02-28 21:56:55
  from '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/credentials.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69a364a7866082_01470261',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'be21be2ac41160f46e6bf6e37ed29d39615e4fb5' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/credentials.tpl',
      1 => 1772315637,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a364a7866082_01470261 (Smarty_Internal_Template $_smarty_tpl) {
?><link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
">
      <i class="fa fa-home"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['home'];?>

    </a></li>
    <li><span class="active"><?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['credentials'];?>
</span></li>
  </ul>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-key lw-head-icon"></i>
      <h5><?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['credentials'];?>
</h5>
    </div>
    <div class="lw-card-body">
      <table class="lw-table">
        <thead>
          <tr>
            <th><?php echo $_smarty_tpl->tpl_vars['lang']->value['credentials']['type'];?>
</th>
            <th><?php echo $_smarty_tpl->tpl_vars['lang']->value['credentials']['username'];?>
</th>
            <th><?php echo $_smarty_tpl->tpl_vars['lang']->value['credentials']['password'];?>
</th>
          </tr>
        </thead>
        <tbody>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['credentials']->value, 'credential');
$_smarty_tpl->tpl_vars['credential']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['credential']->value) {
$_smarty_tpl->tpl_vars['credential']->do_else = false;
?>
          <tr>
            <td><?php echo $_smarty_tpl->tpl_vars['credential']->value['type'];?>
</td>
            <td><code><?php echo $_smarty_tpl->tpl_vars['credential']->value['username'];?>
</code></td>
            <td>
              <span class="lw-pwd" title="Hover to reveal">
                <span class="lw-pwd-text"><?php echo $_smarty_tpl->tpl_vars['credential']->value['password'];?>
</span>
              </span>
            </td>
          </tr>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </tbody>
      </table>
    </div>
    <?php if ($_smarty_tpl->tpl_vars['allowPasswordReset']->value) {?>
    <div class="lw-actions">
      <form action="clientarea.php?action=productdetails" method="post" style="margin:0;">
        <input type="hidden" name="id" value="<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
">
        <input type="hidden" name="modop" value="custom">
        <input type="hidden" name="ma" value="resetcredentials">
        <button type="submit" class="lw-btn lw-btn-warning">
          <i class="fa fa-refresh"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['credentials']['reset'];?>

        </button>
      </form>
    </div>
    <?php }?>
  </div>

</div>
<?php }
}
