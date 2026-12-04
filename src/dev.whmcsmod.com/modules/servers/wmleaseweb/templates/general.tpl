{literal}
<script type="text/javascript" src="modules/servers/wmleaseweb/js/general.js"></script>
{/literal}

{if $le == "1"}
<div>
    <ol class="breadcrumb">
        <li class="active">
            <a href="index.php">{$lang.breadcrumb.home}</a>
        </li>
    </ol>

    <div>

        <TABLE class="table  table-bordered table-condensed">
        <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="id" value="{$serviceid}"/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="a" value="reboot" />
	    {foreach from=$jobs item=job}
            {if $job->isRunning}
                <div class="alert alert-danger"> {$lang.dashboard.pending_job} {$job->type}</div>
            {/if}
        {/foreach}
		<tr><th>{$lang.dashboard.processor}</th><td>{$processor}</td></tr>
		<tr><th>{$lang.dashboard.memory}</th><td>{$memory}</td></tr>
		<tr><th>{$lang.dashboard.harddisk}</th><td>{$hardDisk}</td></tr>
                <tr><th>{$lang.dashboard.hardwareraid}</th><td>{if $server->specs->hardwareRaidCapable}{$lang.dashboard.yes}{else}{$lang.dashboard.no}{/if}</td></tr>
                <tr><td colspan=2>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=credentials"><input type="button" value="{$lang.dashboard.credentials}" class="btn btn-info" style='margin-left:5px;'></a>
	 	        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reboot"><input type="button" value="{$lang.dashboard.reboot}" class="btn btn-danger" style='margin-left:5px;'></a>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=network"><input type="button" value="{$lang.dashboard.network}" class="btn btn-info" style='margin-left:5px;'></a>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rdns"><input type="button" value="{$lang.dashboard.reversedns}" class="btn btn-info" style='margin-left:5px;'></a>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rescue"><input type="button" value="{$lang.dashboard.rescue}" class="btn btn-danger" style='margin-left:5px;'></a>
                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall"><input type="button" value="{$lang.dashboard.reinstall}" class="btn btn-danger" style='margin-left:5px;'></a>
                {if $ipmi}
                    <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=ipmi"><input type="button" value="{$lang.dashboard.ipmi}" class="btn btn-info" style='margin-left:5px;'></a>
                {/if}
                </td></tr></table>
		</form>
   </div>

{else}

	<div class="errorbox">
		{$le}
	</div>
	
{/if}
</div>


