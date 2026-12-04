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
               <li><a href="addonmodules.php?module=teamspeak3&action=listZones"><?php echo $vars['_lang']['txt_menu_manage_tsdns']?></a></li>
           <?php } ?>
           <?php if( $settings['cloudflare'] ){ ?>
               <li role='presentation' class="active"><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
           <?php } ?>

       <?php } ?>

     <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
   </ul>
 </div>

<form method='post'>
     
    <table class='display' id='zones-table'>
        <thead><tr><th>Zone</th><th>Type</th><th>Target</th><th></th></tr></thead>
        <tbody>
<?php
try{
    $cloudflare = new Cloudflare\Zone($settings['cloudflareEmail'], $settings['cloudflareApiKey']);
    $zones = $cloudflare->zones(null,null,null,200);
    foreach( $zones->result as $zone ){
        $zoneIdentifier = $zone->id;
        $dns = new Cloudflare\Zone\Dns($settings['cloudflareEmail'], $settings['cloudflareApiKey']);
        $records = $dns->list_records($zoneIdentifier,'SRV',null,null,null,1,1000);
        foreach( $records->result as $zone ){
            $record = base64_encode(serialize($zone));
?>
            <tr>
                <td><?php echo $zone->zone_name ?></td>
                <td><?php echo $zone->type ?></td>
                <td><?php echo $zone->data->target ?></td>
                <td><input type="radio" name="zone-id" value="<?php echo $record; ?>" checked></td>
            </tr>
<?php
        }
    }
}catch (Exception $e ){
    echo "<div class='alert alert-danger'>Cloudflare error: " . $e->getMessage() . "</div>";
}
?>
        </tbody>
    </table>
<input type="hidden" name="action" value="editcfzone">
<input type="submit" class="btn btn-warning"  value="Edit TSDNS zone">
<a href="https://www.cloudflare.com/a/login" target="_blank" class="btn btn-info">Cloudflare.com login</a>
</form>
