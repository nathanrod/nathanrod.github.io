<link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id={$serviceid}"><i class="fa fa-home"></i> {$lang.breadcrumb.home}</a></li>
    <li><span class="active">{$lang.breadcrumb.rdns}</span></li>
  </ul>

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-exchange lw-head-icon"></i>
      <h5>{$lang.breadcrumb.rdns}</h5>
    </div>
    <div class="lw-card-body">
      <table class="lw-table">
        <thead>
          <tr>
            <th>{$lang.rdns.ip}</th>
            <th style="text-align:center;width:90px;">{$lang.rdns.nulled}</th>
            <th>{$lang.rdns.rdns}</th>
            <th style="width:110px;"></th>
          </tr>
        </thead>
        <tbody>
          {foreach from=$ips item=ip}
          {if $ip.networkType eq 'PUBLIC'}
          <tr>
            <form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&ma=rdns" method="post">
              <input type="hidden" name="id" value="{$serviceid}">
              <input type="hidden" name="modop" value="custom">
              <input type="hidden" name="ma" value="rdns">
              <input type="hidden" name="ipv4" value="{$ip.ip}">
              <input type="hidden" name="nulled_was" value="{if $ip.nullRouted}1{else}0{/if}">
              <td><code style="font-size:13px;">{$ip.ip}</code></td>
              <td style="text-align:center;">
                {if $ip.nullRouted}
                  <input type="checkbox" name="nulled" checked style="width:16px;height:16px;">
                {else}
                  <input type="checkbox" name="nulled" style="width:16px;height:16px;">
                {/if}
              </td>
              <td>
                <input type="text" class="lw-input" name="rdns" value="{$ip.reverseLookup}"
                  style="max-width:100%;width:100%;">
              </td>
              <td>
                <button type="submit" class="lw-btn lw-btn-info" style="width:100%;justify-content:center;">
                  <i class="fa fa-save"></i> {$lang.rdns.update}
                </button>
              </td>
            </form>
          </tr>
          {/if}
          {/foreach}
        </tbody>
      </table>
    </div>
  </div>

</div>
