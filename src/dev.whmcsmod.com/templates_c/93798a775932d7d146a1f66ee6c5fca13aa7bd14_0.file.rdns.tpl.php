<?php
/* Smarty version 4.5.3, created on 2026-02-28 21:57:44
  from '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/rdns.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69a364d8b49209_05978531',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '93798a775932d7d146a1f66ee6c5fca13aa7bd14' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/rdns.tpl',
      1 => 1772315853,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a364d8b49209_05978531 (Smarty_Internal_Template $_smarty_tpl) {
?><link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
"><i class="fa fa-home"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['home'];?>
</a></li>
    <li><span class="active"><?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['rdns'];?>
</span></li>
  </ul>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-exchange lw-head-icon"></i>
      <h5><?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['rdns'];?>
</h5>
    </div>
    <div class="lw-card-body">
      <table class="lw-table">
        <thead>
          <tr>
            <th><?php echo $_smarty_tpl->tpl_vars['lang']->value['rdns']['ip'];?>
</th>
            <th style="text-align:center;width:90px;"><?php echo $_smarty_tpl->tpl_vars['lang']->value['rdns']['nulled'];?>
</th>
            <th><?php echo $_smarty_tpl->tpl_vars['lang']->value['rdns']['rdns'];?>
</th>
            <th style="width:110px;"></th>
          </tr>
        </thead>
        <tbody>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['ips']->value, 'ip');
$_smarty_tpl->tpl_vars['ip']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['ip']->value) {
$_smarty_tpl->tpl_vars['ip']->do_else = false;
?>
          <?php if ($_smarty_tpl->tpl_vars['ip']->value['networkType'] == 'PUBLIC') {?>
          <tr>
            <form action="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&ma=rdns" method="post">
              <input type="hidden" name="id" value="<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
">
              <input type="hidden" name="modop" value="custom">
              <input type="hidden" name="ma" value="rdns">
              <input type="hidden" name="ipv4" value="<?php echo $_smarty_tpl->tpl_vars['ip']->value['ip'];?>
">
              <input type="hidden" name="nulled_was" value="<?php if ($_smarty_tpl->tpl_vars['ip']->value['nullRouted']) {?>1<?php } else { ?>0<?php }?>">
              <td><code style="font-size:13px;"><?php echo $_smarty_tpl->tpl_vars['ip']->value['ip'];?>
</code></td>
              <td style="text-align:center;">
                <?php if ($_smarty_tpl->tpl_vars['ip']->value['nullRouted']) {?>
                  <input type="checkbox" name="nulled" checked style="width:16px;height:16px;">
                <?php } else { ?>
                  <input type="checkbox" name="nulled" style="width:16px;height:16px;">
                <?php }?>
              </td>
              <td>
                <input type="text" class="lw-input" name="rdns" value="<?php echo $_smarty_tpl->tpl_vars['ip']->value['reverseLookup'];?>
"
                  style="max-width:100%;width:100%;">
              </td>
              <td>
                <button type="submit" class="lw-btn lw-btn-info" style="width:100%;justify-content:center;">
                  <i class="fa fa-save"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['rdns']['update'];?>

                </button>
              </td>
            </form>
          </tr>
          <?php }?>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </tbody>
      </table>
    </div>
  </div>

</div>
<?php }
}
