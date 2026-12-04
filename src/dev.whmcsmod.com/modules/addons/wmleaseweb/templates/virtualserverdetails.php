<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


$html .= "
<ol class='breadcrumb'>
    <li><a href='addonmodules.php?module=wmleaseweb'>Home</a></li>
     <li>Dedicated servers</li>
    <li class='active'>Server details</li>
</ol>

";

$client = new \Leaseweb\VirtualServer( $apiKey);
$serverInfo = $client->getServer( $_POST['serverId'] );
$serverInfo = $serverInfo->virtualServers[0];
$html .= '
<div>
    <div  id="general">
        <TABLE class="table table-striped table-bordered table-condensed">
            <TR><TD class="breadcrumb">Server name: </TD><TD>' . $serverInfo->serverName . '</TD></TR>
            <TR><TD class="breadcrumb">Reference: </TD><TD>' . $serverInfo->reference . '</TD></TR>
            <TR><TD class="breadcrumb">Created at: </TD><TD>' . $serverInfo->administrativeInfo->createdAt . '</TD></TR>
            <TR><TD class="breadcrumb">Ipv4: </TD><TD>' . $serverInfo->ipAddresses[0]->ip . '</TD></TR>
            <TR><TD class="breadcrumb">Template: </TD><TD>' . $serverInfo->template . '</TD></TR>
            <TR><TD class="breadcrumb">State: </TD><TD>' .  $serverInfo->state . '</TD></TR>
            <TR><TD class="breadcrumb">Mac address: </TD><TD>' .  $serverInfo->macAddress . '</TD></TR>
            <TR><TD class="breadcrumb">Data traffic pack: </TD><TD>' .  $serverInfo->dataTrafficPack . '</TD></TR>
            <TR><TD class="breadcrumb">Data traffic limit: </TD><TD>' .  $serverInfo->dataTrafficLimit . '</TD></TR>
        </TABLE>
     </div>
</div>';

