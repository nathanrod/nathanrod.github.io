<link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id={$serviceid}">
      <i class="fa fa-home"></i> {$lang.breadcrumb.home}
    </a></li>
    <li><span class="active">{$lang.breadcrumb.credentials}</span></li>
  </ul>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-key lw-head-icon"></i>
      <h5>{$lang.breadcrumb.credentials}</h5>
    </div>
    <div class="lw-card-body">
      <table class="lw-table">
        <thead>
          <tr>
            <th>{$lang.credentials.type}</th>
            <th>{$lang.credentials.username}</th>
            <th>{$lang.credentials.password}</th>
          </tr>
        </thead>
        <tbody>
          {foreach from=$credentials item=credential}
          <tr>
            <td>{$credential.type}</td>
            <td><code>{$credential.username}</code></td>
            <td>
              <span class="lw-pwd" title="Hover to reveal">
                <span class="lw-pwd-text">{$credential.password}</span>
              </span>
            </td>
          </tr>
          {/foreach}
        </tbody>
      </table>
    </div>
    {if $allowPasswordReset}
    <div class="lw-actions">
      <form action="clientarea.php?action=productdetails" method="post" style="margin:0;">
        <input type="hidden" name="id" value="{$serviceid}">
        <input type="hidden" name="modop" value="custom">
        <input type="hidden" name="ma" value="resetcredentials">
        <button type="submit" class="lw-btn lw-btn-warning">
          <i class="fa fa-refresh"></i> {$lang.credentials.reset}
        </button>
      </form>
    </div>
    {/if}
  </div>

</div>
