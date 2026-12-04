<link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

{if $le == "1"}
<div class="lw-wrap">

  {if $success}
    <div class="lw-alert lw-alert-success">
      <i class="fa fa-check-circle"></i> {$lang.dashboard.success}
    </div>
  {/if}

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-server lw-head-icon"></i>
      <h5>{$lang.breadcrumb.home}</h5>
      {if $state == 'RUNNING'}
        <span class="lw-badge lw-badge-running" style="margin-left:auto;"><span class="lw-badge-dot"></span>{$state}</span>
      {elseif $state == 'STOPPED'}
        <span class="lw-badge lw-badge-stopped" style="margin-left:auto;"><span class="lw-badge-dot"></span>{$state}</span>
      {else}
        <span class="lw-badge lw-badge-other" style="margin-left:auto;"><span class="lw-badge-dot"></span>{$state}</span>
      {/if}
    </div>

    <div class="lw-card-body">
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-microchip"></i>{$lang.dashboard.processor}</span>
        <span class="lw-value">{$processor}</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-database"></i>{$lang.dashboard.memory}</span>
        <span class="lw-value">{$memory}</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-hdd-o"></i>{$lang.dashboard.harddisk}</span>
        <span class="lw-value">{$hardDisk}</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-cubes"></i>{$lang.dashboard.instance_type}</span>
        <span class="lw-value">{$instanceType}</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-globe"></i>{$lang.dashboard.region}</span>
        <span class="lw-value">{$region}</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-desktop"></i>{$lang.dashboard.os}</span>
        <span class="lw-value">{$os}</span>
      </div>
      <div class="lw-row">
        <span class="lw-label"><i class="fa fa-sitemap"></i>{$lang.dashboard.ips}</span>
        <span class="lw-value">{$ips}</span>
      </div>
    </div>

    <div class="lw-actions">
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=credentials"
         class="lw-btn lw-btn-primary">
        <i class="fa fa-key"></i> {$lang.dashboard.credentials}
      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=start"
         class="lw-btn lw-btn-success">
        <i class="fa fa-play"></i> {$lang.dashboard.start}
      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=stop"
         class="lw-btn lw-btn-danger"
         onclick="return confirm('{$lang.dashboard.modalrestart}')">
        <i class="fa fa-stop"></i> {$lang.dashboard.stop}
      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reboot"
         class="lw-btn lw-btn-warning"
         onclick="return confirm('{$lang.dashboard.modalrestart}')">
        <i class="fa fa-refresh"></i> {$lang.dashboard.reboot}
      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=network"
         class="lw-btn lw-btn-info">
        <i class="fa fa-bar-chart"></i> {$lang.dashboard.network}
      </a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rdns"
         class="lw-btn lw-btn-info">
        <i class="fa fa-exchange"></i> {$lang.dashboard.reversedns}
      </a>
      {if $allowRemote}
        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rescue"
           class="lw-btn lw-btn-secondary">
          <i class="fa fa-terminal"></i> {$lang.dashboard.rescue}
        </a>
      {/if}
      {if $allowReinstall}
        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall"
           class="lw-btn lw-btn-danger">
          <i class="fa fa-repeat"></i> {$lang.dashboard.reinstall}
        </a>
      {/if}
      {if $allowSnapshots}
        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=snapshots"
           class="lw-btn lw-btn-warning">
          <i class="fa fa-camera"></i> {$lang.dashboard.snapshots}
        </a>
      {/if}
    </div>
  </div>

</div>
{else}
<div class="lw-wrap">
  <div class="lw-alert lw-alert-danger">
    <i class="fa fa-exclamation-circle"></i> {$le}
  </div>
</div>
{/if}


