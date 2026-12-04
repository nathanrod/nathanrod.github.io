<?php
/* Smarty version 4.5.3, created on 2026-02-28 21:57:44
  from '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/overview.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.3',
  'unifunc' => 'content_69a364d89d6b68_76216637',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7d8d5135166c7aa7767f50130153db5fb82227cc' => 
    array (
      0 => '/var/www/dev.whmcsmod.com/modules/servers/leasewebcloud/templates/overview.tpl',
      1 => 1772315854,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_69a364d89d6b68_76216637 (Smarty_Internal_Template $_smarty_tpl) {
?><link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<?php if ($_smarty_tpl->tpl_vars['le']->value == "1") {?>
<div class="lw-wrap">

  <?php if ($_smarty_tpl->tpl_vars['success']->value) {?>
    <div class="lw-alert lw-alert-success">
      <i class="fa fa-check-circle"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['success'];?>

    </div>
  <?php }?>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-server lw-head-icon"></i>
      <h5><?php echo $_smarty_tpl->tpl_vars['lang']->value['breadcrumb']['home'];?>
</h5>
      <?php if ($_smarty_tpl->tpl_vars['state']->value == 'RUNNING') {?>
        <span class="lw-badge lw-badge-running" style="margin-left:auto;"><span class="lw-badge-dot"></span><?php echo $_smarty_tpl->tpl_vars['state']->value;?>
</span>
      <?php } elseif ($_smarty_tpl->tpl_vars['state']->value == 'STOPPED') {?>
        <span class="lw-badge lw-badge-stopped" style="margin-left:auto;"><span class="lw-badge-dot"></span><?php echo $_smarty_tpl->tpl_vars['state']->value;?>
</span>
      <?php } else { ?>
        <span class="lw-badge lw-badge-other" style="margin-left:auto;"><span class="lw-badge-dot"></span><?php echo $_smarty_tpl->tpl_vars['state']->value;?>
</span>
      <?php }?>
    </div>

    <div class="lw-card-body">
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-microchip"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['processor'];?>
</span>
        <span class="lw-value"><?php echo $_smarty_tpl->tpl_vars['processor']->value;?>
</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-database"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['memory'];?>
</span>
        <span class="lw-value"><?php echo $_smarty_tpl->tpl_vars['memory']->value;?>
</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-hdd-o"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['harddisk'];?>
</span>
        <span class="lw-value"><?php echo $_smarty_tpl->tpl_vars['hardDisk']->value;?>
</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-cubes"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['instance_type'];?>
</span>
        <span class="lw-value"><?php echo $_smarty_tpl->tpl_vars['instanceType']->value;?>
</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-globe"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['region'];?>
</span>
        <span class="lw-value"><?php echo $_smarty_tpl->tpl_vars['region']->value;?>
</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-desktop"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['os'];?>
</span>
        <span class="lw-value"><?php echo $_smarty_tpl->tpl_vars['os']->value;?>
</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-sitemap"></i><?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['ips'];?>
</span>
        <span class="lw-value"><?php echo $_smarty_tpl->tpl_vars['ips']->value;?>
</span>
      </div>
    </div>

    <div class="lw-actions">
      <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=credentials"
         class="lw-btn lw-btn-primary">
        <i class="fa fa-key"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['credentials'];?>

      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=start"
         class="lw-btn lw-btn-success">
        <i class="fa fa-play"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['start'];?>

      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=stop"
         class="lw-btn lw-btn-danger"
         onclick="return confirm('<?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['modalrestart'];?>
')">
        <i class="fa fa-stop"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['stop'];?>

      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=reboot"
         class="lw-btn lw-btn-warning"
         onclick="return confirm('<?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['modalrestart'];?>
')">
        <i class="fa fa-refresh"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['reboot'];?>

      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=network"
         class="lw-btn lw-btn-info">
        <i class="fa fa-bar-chart"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['network'];?>

      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=rdns"
         class="lw-btn lw-btn-info">
        <i class="fa fa-exchange"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['reversedns'];?>

      </a>
      <?php if ($_smarty_tpl->tpl_vars['allowRemote']->value) {?>
        <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=rescue"
           class="lw-btn lw-btn-secondary">
          <i class="fa fa-terminal"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['rescue'];?>

        </a>
      <?php }?>
      <?php if ($_smarty_tpl->tpl_vars['allowReinstall']->value) {?>
        <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=reinstall"
           class="lw-btn lw-btn-danger">
          <i class="fa fa-repeat"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['reinstall'];?>

        </a>
      <?php }?>
      <?php if ($_smarty_tpl->tpl_vars['allowSnapshots']->value) {?>
        <a href="clientarea.php?action=productdetails&modop=custom&id=<?php echo $_smarty_tpl->tpl_vars['serviceid']->value;?>
&a=snapshots"
           class="lw-btn lw-btn-warning">
          <i class="fa fa-camera"></i> <?php echo $_smarty_tpl->tpl_vars['lang']->value['dashboard']['snapshots'];?>

        </a>
      <?php }?>
    </div>
  </div>

</div>
<?php } else { ?>
<div class="lw-wrap">
  <div class="lw-alert lw-alert-danger">
    <i class="fa fa-exclamation-circle"></i> <?php echo $_smarty_tpl->tpl_vars['le']->value;?>

  </div>
</div>
<?php }?>


<?php }
}
