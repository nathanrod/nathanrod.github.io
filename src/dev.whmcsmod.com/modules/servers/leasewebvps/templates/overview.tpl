<style>
    .info-card {
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      background-color: #fff;
    }
    .info-row {
      border-bottom: 1px solid #eee;
      padding: 10px 0;
    }
    .info-row:last-child {
      border-bottom: none;
    }
    .btn-custom {
      margin: 5px;
      min-width: 100px;
    }
    @media only screen and (max-width: 600px) {
        .btn-custom {
            width:100%;
        }
    }
  </style>

{if $le == "1"}
<div>

    <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
              <li class="breadcrumb-item active">
                  <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
              </li>
          </ol>
     </nav>


    {if $success}
        <div class="alert alert-success">
             <p>{$lang.dashboard.success}</p>
        </div>

    {/if}
    <div>

        <div class="container my-4">
  <div class="info-card shadow-sm">
    <div class="row info-row">
      <div class="col-6 font-weight-bold">{$lang.dashboard.processor}</div>
      <div class="col-6 text-right">{$processor}</div>
    </div>
    <div class="row info-row">
      <div class="col-6 font-weight-bold">{$lang.dashboard.memory}</div>
      <div class="col-6 text-right">{$memory}</div>
    </div>
    <div class="row info-row">
      <div class="col-6 font-weight-bold">{$lang.dashboard.harddisk}</div>
      <div class="col-6 text-right">{$hardDisk}</div>
    </div>
    <div class="row info-row">
      <div class="col-6 font-weight-bold">{$lang.dashboard.os}</div>
      <div class="col-6 text-right">{$os}</div>
    </div>
    <div class="row info-row">
      <div class="col-6 font-weight-bold">{$lang.dashboard.ips}</div>
      <div class="col-6 text-right text-break">{$ips}</div>
    </div>
    <div class="row info-row">
      <div class="col-6 font-weight-bold">{$lang.dashboard.state}</div>
      <div class="col-6 text-right">{$state}</div>
    </div>

    <div class="text-center mt-3">
      <form action="clientarea.php?action=productdetails" method="post">
      <input type="hidden" name="id" value="{$serviceid}"/>
      <input type="hidden" name="modop" value="custom" />
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=credentials"><input type="button" value="{$lang.dashboard.credentials}" class="btn btn-info btn-custom"</a>
      <a onclick="return confirm('{$lang.dashboard.modalrestart}')" href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reboot"><input type="button" value="{$lang.dashboard.reboot}" class="btn btn-danger btn-custom"></a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=start"><input type="button" value="{$lang.dashboard.start}" class="btn btn-success btn-custom"></a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=stop"><input type="button" value="{$lang.dashboard.stop}" class="btn btn-danger btn-custom" style='margin-left:5px;'></a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=network"><input type="button" value="{$lang.dashboard.network}" class="btn btn-info btn-custom"></a>
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rdns"><input type="button" value="{$lang.dashboard.reversedns}" class="btn btn-info btn-custom"></a>
      {if $allowRemote}
          <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rescue"><input type="button" value="{$lang.dashboard.rescue}" class="btn btn-info btn-custom"></a>
      {/if}
      {if $allowReinstall}
          <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall"><input type="button" value="{$lang.dashboard.reinstall}" class="btn btn-danger btn-custom"></a>
      {/if}
    </div>
  </div>
</div>
</div>
{else}

	<div class="errorbox">
		{$le}
	</div>
	
{/if}
</div>


