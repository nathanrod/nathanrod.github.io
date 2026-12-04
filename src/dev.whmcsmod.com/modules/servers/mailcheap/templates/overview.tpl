<h3>{$LANG.clientareaproductdetails}</h3>

<hr>

<div class="row">
    <div class="col-sm-5">
        {$LANG.clientareahostingregdate}
    </div>
    <div class="col-sm-7">
        {$regdate}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.orderproduct}
    </div>
    <div class="col-sm-7">
        {$groupname} - {$product}
    </div>
</div>

{if $type eq "server"}
    {if $domain}
        <div class="row">
            <div class="col-sm-5">
                {$LANG.serverhostname}
            </div>
            <div class="col-sm-7">
                {$domain}
            </div>
        </div>
    {/if}
    {if $dedicatedip}
        <div class="row">
            <div class="col-sm-5">
                {$LANG.primaryIP}
            </div>
            <div class="col-sm-7">
                {$dedicatedip}
            </div>
        </div>
    {/if}
    {if $assignedips}
        <div class="row">
            <div class="col-sm-5">
                {$LANG.assignedIPs}
            </div>
            <div class="col-sm-7">
                {$assignedips|nl2br}
            </div>
        </div>
    {/if}
    {if $ns1 || $ns2}
        <div class="row">
            <div class="col-sm-5">
                {$LANG.domainnameservers}
            </div>
            <div class="col-sm-7">
                {$ns1}<br />{$ns2}
            </div>
        </div>
    {/if}
{else}
    {if $domain}
        <div class="row">
            <div class="col-sm-5">
                {$LANG.orderdomain}
            </div>
            <div class="col-sm-7">
                {$domain}
                <a href="http://{$domain}" target="_blank" class="btn btn-default btn-xs">{$LANG.visitwebsite} <i class="fas fa-external-link-alt"></i></a>
            </div>
        </div>
    {/if}
    {if $username}
        <div class="row">
            <div class="col-sm-5">
                {$LANG.serverusername}
            </div>
            <div class="col-sm-7">
                {$username}
            </div>
        </div>
    {/if}
    {if $serverdata}
        <div class="row">
            <div class="col-sm-5">
                {$LANG.servername}
            </div>
            <div class="col-sm-7">
                {$serverdata.hostname}
            </div>
        </div>
        <div class="row">
            <div class="col-sm-5">
                {$LANG.domainregisternsip}
            </div>
            <div class="col-sm-7">
                {$serverdata.ipaddress}
            </div>
        </div>
        {if $serverdata.nameserver1 || $serverdata.nameserver2 || $serverdata.nameserver3 || $serverdata.nameserver4 || $serverdata.nameserver5}
            <div class="row">
                <div class="col-sm-5">
                    {$LANG.domainnameservers}
                </div>
                <div class="col-sm-7">
                    {if $serverdata.nameserver1}{$serverdata.nameserver1} ({$serverdata.nameserver1ip})<br />{/if}
                    {if $serverdata.nameserver2}{$serverdata.nameserver2} ({$serverdata.nameserver2ip})<br />{/if}
                    {if $serverdata.nameserver3}{$serverdata.nameserver3} ({$serverdata.nameserver3ip})<br />{/if}
                    {if $serverdata.nameserver4}{$serverdata.nameserver4} ({$serverdata.nameserver4ip})<br />{/if}
                    {if $serverdata.nameserver5}{$serverdata.nameserver5} ({$serverdata.nameserver5ip})<br />{/if}
                </div>
            </div>
        {/if}
    {/if}
{/if}

{if $dedicatedip}
    <div class="row">
        <div class="col-sm-5">
            {$LANG.domainregisternsip}
        </div>
        <div class="col-sm-7">
            {$dedicatedip}
        </div>
    </div>
{/if}

{foreach from=$configurableoptions item=configoption}
    <div class="row">
        <div class="col-sm-5">
            {$configoption.optionname}
        </div>
        <div class="col-sm-7">
            {if $configoption.optiontype eq 3}
                {if $configoption.selectedqty}
                    {$LANG.yes}
                {else}
                    {$LANG.no}
                {/if}
            {elseif $configoption.optiontype eq 4}
                {$configoption.selectedqty} x {$configoption.selectedoption}
            {else}
                {$configoption.selectedoption}
            {/if}
        </div>
    </div>
{/foreach}

{foreach from=$productcustomfields item=customfield}
    <div class="row">
        <div class="col-sm-5">
            {$customfield.name}
        </div>
        <div class="col-sm-7">
            {$customfield.value}
        </div>
    </div>
{/foreach}

{if $lastupdate}
    <div class="row">
        <div class="col-sm-5">
            {$LANG.clientareadiskusage}
        </div>
        <div class="col-sm-7">
            {$diskusage}MB / {$disklimit}MB ({$diskpercent})
        </div>
    </div>
    <div class="row">
        <div class="col-sm-5">
            {$LANG.clientareabwusage}
        </div>
        <div class="col-sm-7">
            {$bwusage}MB / {$bwlimit}MB ({$bwpercent})
        </div>
    </div>
{/if}

<div class="row">
    <div class="col-sm-5">
        {$LANG.orderpaymentmethod}
    </div>
    <div class="col-sm-7">
        {$paymentmethod}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.firstpaymentamount}
    </div>
    <div class="col-sm-7">
        {$firstpaymentamount}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.recurringamount}
    </div>
    <div class="col-sm-7">
        {$recurringamount}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.clientareahostingnextduedate}
    </div>
    <div class="col-sm-7">
        {$nextduedate}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.orderbillingcycle}
    </div>
    <div class="col-sm-7">
        {$billingcycle}
    </div>
</div>

<div class="row">
    <div class="col-sm-5">
        {$LANG.clientareastatus}
    </div>
    <div class="col-sm-7">
        {$status}
    </div>
</div>

{if $suspendreason}
    <div class="row">
        <div class="col-sm-5">
            {$LANG.suspendreason}
        </div>
        <div class="col-sm-7">
            {$suspendreason}
        </div>
    </div>
{/if}

<hr>

<div class="row">

    {if $packagesupgrade}
        <div class="col-sm-4">
            <a href="upgrade.php?type=package&amp;id={$id}" class="btn btn-success btn-block">
                {$LANG.upgrade}
            </a>
        </div>
    {/if}

    {if $pendingcancellation}
    <div class="alert alert-info">
     	< class="fas fa-exclamation-triangle"></i>&nbsp;
     	We're sorry to see that a cancellation request is currently <em>Pending</em> for this service.
     	Please <a class="alert-link" href="https://billing.chillidoghosting.com/submitticket.php?step=2&deptid=1">Contact Support</a> if this is an error.
    </div>
    {/if}
</div>

<!-- DASHBOARD -->
{if $status eq 'Active'}
{if $verificationCode}
     </br>
     <div class="alert alert-danger">
     	<i class="fas fa-exclamation-triangle"></i>&nbsp;
     	In order to verify your domain, Please add a <code>TXT</code> record to your DNS.
     	If you <a class="alert-link" href="https://billing.chillidoghosting.com/knowledgebase/122/How-do-I-tell-if-my-domain-points-to-Chillidog.html" target="_blank">use our NameServers</a>,
     	this will be done via the DNS Editor in the
     	<a class="alert-link" href="https://billing.chillidoghosting.com/knowledgebase/117/How-do-I-access-my-Control-Panel.html" target="_blank">Control Panel</a>.
     	If you use CloudFlare, you will have to do this via their website.
     	Your verification code is: <code>{$verificationCode}</code>
    </div>
{else if !$domainExists}
    </br>
    <div class="alert alert-danger">
    		<i class="fas fa-exclamation-triangle"></i>&nbsp;
    		Domain does not exist within product configuration.
    		Please <a class="alert-link" href="https://billing.chillidoghosting.com/submitticket.php?step=2&deptid=1">Contact Support</a>
    		and we will be happy to help. (Error Code MC-100)
    </div>
{else}

<div class="container" style="margin-top:10px;">
<section>
     {if $smarty.get.a && !$smarty.get.error}
         <div class="alert alert-success col-md-8">
             Action: {$smarty.get.a} {$smarty.get.m} {$smarty.get.name}, completed successfully!
         </div>
     {/if}

     {if $smarty.get.error}
         <div class="alert alert-danger col-md-8">
             {$smarty.get.error}
        </div>
     {/if}

</section>
<section>
        <div class="row">
                <div class="col-md-8">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title"><span class="fa fa-envelope"></span> Manage Account</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12 ml-4">
                            <a href="#" data-action="accounts" data-token="{$token}" data-service="{$serviceid}" class="btn btn-dblue btn-lg action-button ml-1" role="button"><span class="fa fa-mail-bulk fa-2x"></span> <br />Email accounts</a>
                            <a href="#" data-action="emailaliases" data-token="{$token}"  data-service="{$serviceid}" class="btn btn-dblue btn-lg action-button" role="button"><span class="fa fa-envelope-open-text fa-2x"></span> <br />Email aliases</a>
                            <a href="#" data-action="domainaliases" data-token="{$token}" data-service="{$serviceid}" class="btn btn-dblue btn-lg action-button" role="button"><span class="fa fa-theater-masks fa-2x"></span> <br />Domain aliases</a>
                            <a href="https://{$hostname}/web/login.html" class="btn btn-dblue btn-lg" role="button" target="_blank"><span class="fa fa-user-shield fa-2x"></span> <br />Control Panel</a>
                            <a href="#" data-action="dkim" data-token="{$token}"  data-service="{$serviceid}" class="btn btn-dblue btn-lg action-button" role="button"><span class="fas fa-key fa-2x"></span> <br />DKIM settings</a>
                            <a href="#" data-action="blocklist" data-token="{$token}"  data-service="{$serviceid}" class="btn btn-dblue btn-lg action-button ml-3" role="button"><span class="fas fa-hand-paper fa-2x"></span> <br />Block/Allow list</a>
                            <a href="#" data-action="thresholds" data-token="{$token}"  data-service="{$serviceid}" class="btn btn-dblue btn-lg action-button" role="button"><span class="fas fa-shield-alt fa-2x"></span> <br />Spam thresholds</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
{/if}
<script src="modules/servers/mailcheap/templates/assets/js/app.js"></script>
{/if}
