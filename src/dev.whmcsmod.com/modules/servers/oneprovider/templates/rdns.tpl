<div class="tab-pane" id="rdns">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active breadcrumb-item">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionRdns">{$lang.breadcrumb.rdns}</a>
        </li>
    </ol>

    {if $smarty.get.success}
         <div class="alert alert-success">
             Settings saved successfully
         </div>
    {/if}
    <table class="table  table-bordered table-condensed">
        <tr><th>{$lang.rdns.ip}</th><th>{$lang.rdns.rdns}</th><th></th></tr>

    {foreach from=$serverDetails->server_info->ip item=ip}
        <form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&ma=rdns" method="post">
        <input type="hidden" name="id" value="{$serviceid}"/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="rdns" />
        <input type="hidden" name="ipv4" value="{$ip->address}"/>
        {if $ip->type eq 'public' || $ip->type eq 'failover'}
            <tr><td>{$ip->address} </td><td><input type="text" name="rdns" value="{$ip->reverse}"></td><td><input type="submit" value="{$lang.rdns.update}" class="btn btn-warning"></td></tr>
        {/if}
        </form>
    {/foreach}

    {foreach from=$serverDetails->ips item=ip}
         <form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&ma=rdns" method="post">
         <input type="hidden" name="id" value="{$serviceid}"/>
         <input type="hidden" name="modop" value="custom" />
         <input type="hidden" name="ma" value="rdns" />
         <input type="hidden" name="ipv4" value="{$ip->id}"/>
         <tr><td>{$ip->address} </td><td><input type="text" name="rdns" value="{$ip->reverse}"></td><td><input type="submit" value="{$lang.rdns.update}" class="btn btn-warning"></td></tr>
         </form>
     {/foreach}

    {if $serverDetails->serverNetwork->routing->ipv4}
         <form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&ma=rdns" method="post">
             <input type="hidden" name="id" value="{$serviceid}"/>
             <input type="hidden" name="modop" value="custom" />
             <input type="hidden" name="ma" value="rdns" />
             <input type="hidden" name="ipv4" value="{$serverDetails->serverNetwork->routing->ipv4->ip}"/>
             <tr><td>{$serverDetails->serverNetwork->routing->ipv4->ip} </td><td><input type="text" name="rdns" value=""></td><td><input type="submit" value="{$lang.rdns.update}" class="btn btn-warning"></td></tr>
         </form>
     {/if}

     </table>
   </div>

