<form='POST'>
    <table class='display' id='zones-table'>
        <thead><tr><th>Zone</th><th>Target</th><th>Actions</th></tr></thead>
        <tbody>
<?php
try{

    $cloudflare = new Cloudflare\Zone($vars['cloudflareEmail'], $vars['cloudflareApiKey']);
    $zones = $cloudflare->zones('whmcsmod.com');
    $cloudflareIdentifier = $zones->result[0]->id;
    $dns = new Cloudflare\Zone\Dns($vars['cloudflareEmail'], $vars['cloudflareApiKey']);
    $records = $dns->list_records($cloudflareIdentifier);
var_dump($records);die();

    $tsdnsClient = new \Tsdns\Server( $vars['tsdns_api_url'], $vars['tsdns_api_key']);
    $request = $tsdnsClient->getZones();
    $zones = json_decode( $request->body );
    foreach( $zones->message as $zone ){
?>
            <tr>
                <td><?php echo $zone->zone ?></td>
                <td><?php echo $zone->target ?></td>
                <td>
                    <a href="addonmodules.php?module=teamspeak3&action=editzone&zid=<?php echo  $zone->id ?>"><img height="20" width="20px" src="../modules/addons/teamspeak3/resources/edit.png"</a>
                    <a onclick="return confirm('WARNING!: Are you sure you want to delete the zone?');" href="addonmodules.php?module=teamspeak3&action=deletezone&zid=<?php echo  $zone->id ?>"><img height="20" width="20px" src="../modules/addons/teamspeak3/resources/delete.png"</a>
                </td>
            </tr>
<?php
    }
}catch (Exception $a ){
    echo "Could not connect to Tsdns server " . $vars['tsdns_api_key'];
}
?>
        </tbody>
    </table>
</form>
