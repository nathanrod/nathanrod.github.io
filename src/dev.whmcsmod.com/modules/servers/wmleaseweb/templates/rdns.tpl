<div class="tab-pane" id="rdns">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rdns">{$lang.breadcrumb.rdns}</a>
        </li>
    </ol>

    <table class="table  table-bordered table-condensed">
        <tr><th>{$lang.rdns.ip}</th><th>{$lang.rdns.gateway}</th><th>{$lang.rdns.nulled}</th><th>{$lang.rdns.rdns}</th><th></th></tr>

    {foreach from=$ips item=ip}
        <form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&ma=rdns" method="post">
        <input type="hidden" name="id" value="{$serviceid}"/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="rdns" />
        <input type="hidden" name="ipv4" value="{$ip->ip}"/>
        {if $ip->networkType eq 'PUBLIC'}
            <tr><td>{$ip->ip} </td><td>{$ip->gateway}</td><td>{if $ip->nullRouted}<input type="checkbox" name="nulled" checked>{else}<input type="checkbox" name="nulled">{/if}</td><td><input type="text" name="rdns" value="{$ip->reverseLookup}"></td><td><input type="submit" value="{$lang.rdns.update}" class="btn btn-warning"></td></tr>
        {/if}
        </form>
        {/foreach}

        </TABLE>
   </div>

