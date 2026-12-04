 <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.js"></script>
 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.css">
 <script>
       $(document).ready( function () {
           $('#zones-table').DataTable({
               responsive: true
           });
       } );
 </script>

 <div class='licensinglinksbar' style="margin-bottom:10px;">
   <ul class='nav nav-pills'>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
     <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>
     <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
     <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
     <?php if( $settings['enable_tsdns'] ){ ?>
         <?php if( $settings['tsdns'] ){ ?>
             <li class="active"><a href="addonmodules.php?module=teamspeak3&action=listZones"><?php echo $vars['_lang']['txt_menu_manage_tsdns']?></a></li>
         <?php } ?>
         <?php if( $settings['cloudflare'] ){ ?>
             <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
         <?php } ?>

     <?php } ?>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
   </ul>
 </div>



<form method='post'>
    <table class='display' id='zones-table'>
        <thead><tr><th>Zone</th><th>Target</th><th>Actions</th></tr></thead>
        <tbody>
<?php
try{
    $tsdnsClient = new \Tsdns\Server( $settings['tsdns_api_url'], $settings['tsdns_api_key']);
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
    echo "<div class='alert alert-danger'>Could not connect to Tsdns server " . $vars['tsdns_api_url'] . "</div>";
}
?>
        </tbody>
    </table>
</form>
