 <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.24/css/jquery.dataTables.css">
<script>
     $(document).ready( function () {
         $('#servers').DataTable({
             responsive: true
         });
     } );
 </script>


<div class='licensinglinksbar' style="margin-bottom:10px;">
   <ul class='nav nav-pills'>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
     <li role='presentation' class="active"><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
     <?php if( $settings['enable_tsdns'] ){ ?>
          <?php if( $settings['tsdns'] ){ ?>
              <li><a href="addonmodules.php?module=teamspeak3&action=listZones"><?php echo $vars['_lang']['txt_menu_manage_tsdns']?></a></li>
          <?php } ?>
          <?php if( $settings['cloudflare'] ){ ?>
              <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
          <?php } ?>

      <?php } ?>

     <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
   </ul>
</div>

<div class="alert alert-info">
    <?php echo $vars['_lang']['txt_manage_description']; ?>
</div>

<form method='GET'>
    <table id="servers" class='table table-striped table-bordered table-condensed'>
        <thead>
        <tr>
            <th> <?php echo $vars['_lang']['txt_name']; ?></th>
            <th> <?php echo $vars['_lang']['txt_ip_address']; ?> </th>
            <th><?php echo $vars['_lang']['txt_hostname']; ?></th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($servers as $server) {
            $serverip = explode(':', $server->ipaddress);
            echo  '<tr><td>'.$server->name.'</td><td>'.$server->ipaddress.'</td><td>'.$server->hostname."</td><td><input type='radio' name='tsip' value='".$server->ipaddress."' checked></td></tr>";
        }?>
        </tbody>
    </table>
    <?php if ($servers) { ?>
        <br><input type='submit' name='action' value='Manage' class='btn btn-success'>
        <!-- <input type='submit' name='action' value='Security' class='btn btn-warning' style='margin-left:5px;'> -->
        <input type='hidden' name='module' value='teamspeak3'>
    <?php } ?>
</form>

