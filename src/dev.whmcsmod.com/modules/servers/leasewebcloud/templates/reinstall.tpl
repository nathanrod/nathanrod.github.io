<link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id={$serviceid}"><i class="fa fa-home"></i> {$lang.breadcrumb.home}</a></li>
    <li><span class="active">{$lang.breadcrumb.reinstall}</span></li>
  </ul>

  {if $success}
    <div class="lw-alert lw-alert-success">
      <i class="fa fa-check-circle"></i>
      <span>{$lang.reinstall.success}</span>
    </div>
  {/if}

  {if $reinstallError}
    <div class="lw-alert lw-alert-danger">
      <i class="fa fa-exclamation-circle"></i>
      <span>{$reinstallError}</span>
    </div>
  {/if}

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-repeat lw-head-icon"></i>
      <h5>{$lang.breadcrumb.reinstall}</h5>
    </div>
    <div style="padding:20px;">
      <div class="lw-alert lw-alert-warning">
        <i class="fa fa-exclamation-triangle"></i>
        <span>{$lang.reinstall.description}</span>
      </div>

      <form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall"
            method="post"
            onsubmit="return confirm('{$lang.reinstall.confirm}')">
        <input type="hidden" name="id" value="{$serviceid}">
        <input type="hidden" name="modop" value="custom">
        <input type="hidden" name="a" value="reinstall">
        <input type="hidden" name="ma" value="reinstall">

        <div class="lw-form-group">
          <label class="lw-label-text">
            <i class="fa fa-desktop" style="color:#94a3b8;margin-right:6px;"></i>{$lang.reinstall.operating_system}
          </label>
          <select name="reinstallOs" class="lw-input">
            {foreach from=$operatingSystems item=image}
            <option value="{$image.id}">{$image.name}</option>
            {/foreach}
          </select>
        </div>

        <button type="submit" class="lw-btn lw-btn-danger">
          <i class="fa fa-repeat"></i> {$lang.reinstall.install}
        </button>
      </form>
    </div>
  </div>

</div>
