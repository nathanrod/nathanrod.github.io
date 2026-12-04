<link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id={$serviceid}"><i class="fa fa-home"></i> {$lang.breadcrumb.home}</a></li>
    <li><span class="active">{$lang.breadcrumb.rescue_mode}</span></li>
  </ul>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-terminal lw-head-icon"></i>
      <h5>{$lang.breadcrumb.rescue_mode}</h5>
    </div>
    <div style="padding:20px;">
      <div class="lw-alert lw-alert-info">
        <i class="fa fa-info-circle"></i>
        <span>{$lang.rescue.description}</span>
      </div>
    </div>
    <div class="lw-actions">
      <a href="{$consoleUrl}" class="lw-btn lw-btn-primary" target="_blank" rel="noopener">
        <i class="fa fa-external-link"></i> {$lang.rescue.launch}
      </a>
    </div>
  </div>

</div>

