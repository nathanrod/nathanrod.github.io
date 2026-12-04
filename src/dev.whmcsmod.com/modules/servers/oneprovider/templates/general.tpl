{literal}
<script type="text/javascript" src="modules/servers/wmleaseweb/js/general.js"></script>
{/literal}

{if $le == "1"}
<div>

    {if $assigns->server_info->boot_mode eq "rescue"}
        <div class="alert alert-warning">
            {$lang.rescue_enabled}
        </div>
    {/if}

    {if $assigns->server_info->boot_mode eq "install"}
        <div class="alert alert-warning">
            {$lang.pending_install}
        </div>
    {/if}

    <ol class="breadcrumb">
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
    </ol>
    <div>
        <table class="table  table-bordered table-condensed">
        <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="id" value="{$serviceid}"/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="a" value="reboot" />
	    {foreach from=$jobs item=job}
            {if $job->isRunning}
                <div class="alert alert-danger"> {$lang.dashboard.pending_job} {$job->type}</div>
            {/if}
        {/foreach}
		<tr><th>{$lang.dashboard.processor}</th><td>{$server->cpu}</td></tr>
		<tr><th>{$lang.dashboard.memory}</th><td>{$server->ram}</td></tr>
		<tr><th>{$lang.rdns.ip}</th><td>{$server->ip_addr}</td></tr>
		<tr><th>{$lang.dashboard.harddisk}</th><td>{$server->hdd}</td></tr>
		<tr><th>{$lang.dashboard.operating_system}</th><td>{$server->os}</td></tr>
		<tr><th>{$lang.dashboard.boot_mode}</th><td>{$assigns->server_info->boot_mode}</td></tr>
		<tr><th>{$lang.dashboard.power}</th><td>{$assigns->server_info->power}</td></tr>
        <tr>
            <td colspan=2>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionCredentials"><input type="button" value="{$lang.dashboard.credentials}" class="btn btn-info" style='margin-left:5px;'></a>
	 	        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionReboot"><input type="button" value="{$lang.dashboard.reboot}" class="btn btn-danger" style='margin-left:5px;'></a>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionRdns"><input type="button" value="{$lang.dashboard.reversedns}" class="btn btn-info" style='margin-left:5px;'></a>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionRescue"><input type="button" value="{$lang.dashboard.rescue}" class="btn btn-danger" style='margin-left:5px;'></a>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionReinstall"><input type="button" value="{$lang.dashboard.reinstall}" class="btn btn-danger" style='margin-left:5px;'></a>
                {if $ipmi}
                    <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionIpmi"><input type="button" value="{$lang.dashboard.ipmi}" class="btn btn-info" style='margin-left:5px;'></a>
                {/if}
            </td>
        </tr>
        </table>
		</form>
   </div>

{else}

	<div class="errorbox">
		{$le}
	</div>
	
{/if}
</div>


