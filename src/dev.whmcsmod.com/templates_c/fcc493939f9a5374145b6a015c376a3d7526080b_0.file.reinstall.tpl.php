<?php
/* Smarty version 4.5.3, created on 2026-02-28 21:54:06
  from '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/reinstall.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69a363fe5a8462_49225539',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'fcc493939f9a5374145b6a015c376a3d7526080b' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/reinstall.tpl',
      1 => 1772315638,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a363fe5a8462_49225539 (Smarty_Internal_Template $_smarty_tpl) {
?><link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
"><i class="fa fa-home"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['home'];?>
</a></li>
    <li><span class="active"><?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['reinstall'];?>
</span></li>
  </ul>

  <?php if ($_smarty_tpl->tpl_vars['success']->value) {?>
    <div class="lw-alert lw-alert-success">
      <i class="fa fa-check-circle"></i>
      <span><?php echo $_smarty_tpl->tpl_vars['lang']->value['reinstall']['success'];?>
</span>
    </div>
  <?php }?>

  <?php if ($_smarty_tpl->tpl_vars['reinstallError']->value) {?>
    <div class="lw-alert lw-alert-danger">
      <i class="fa fa-exclamation-circle"></i>
      <span><?php echo $_smarty_tpl->tpl_vars['reinstallError']->value;?>
</span>
    </div>
  <?php }?>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-repeat lw-head-icon"></i>
      <h5><?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['reinstall'];?>
</h5>
    </div>
    <div style="padding:20px;">
      <div class="lw-alert lw-alert-warning">
        <i class="fa fa-exclamation-triangle"></i>
        <span><?php echo $_smarty_tpl->tpl_vars['lang']->value['reinstall']['description'];?>
</span>
      </div>

      <form action="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=reinstall"
            method="post"
            onsubmit="return confirm('<?php echo $_smarty_tpl->tpl_vars['lang']->value['reinstall']['confirm'];?>
')">
        <input type="hidden" name="id" value="<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
">
        <input type="hidden" name="modop" value="custom">
        <input type="hidden" name="a" value="reinstall">
        <input type="hidden" name="ma" value="reinstall">

        <div class="lw-form-group">
          <label class="lw-label-text">
            <i class="fa fa-desktop" style="color:#94a3b8;margin-right:6px;"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['reinstall']['operating_system'];?>

          </label>
          <select name="reinstallOs" class="lw-input">
            <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['operatingSystems']->value, 'image');
$_smarty_tpl->tpl_vars['image']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['image']->value) {
$_smarty_tpl->tpl_vars['image']->do_else = false;
?>
            <option value="<?php echo $_smarty_tpl->tpl_vars['image']->value['id'];?>
"><?php echo $_smarty_tpl->tpl_vars['image']->value['name'];?>
</option>
            <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
          </select>
        </div>

        <button type="submit" class="lw-btn lw-btn-danger">
          <i class="fa fa-repeat"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['reinstall']['install'];?>

        </button>
      </form>
    </div>
  </div>

</div>
<?php }
}
