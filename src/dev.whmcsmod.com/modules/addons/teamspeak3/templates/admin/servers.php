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
     <!--<li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
     --><li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
   </ul>
</div>


<?php


try{
    if($success){
        echo  "<div class='successbox' width='100px'>" . $success . "</div>";
    }

    if($error){
        echo  "<div class='errorbox' width='100px'>" . $error . "</div>";
    }



    $sql = "SELECT th.userid,tcv.relid,tcv.value,ts.ipaddress FROM tblhosting th INNER JOIN tblproducts tp ON th.packageid = tp.id INNER JOIN  tblcustomfields tc ON tc.relid = tp.id INNER JOIN tblcustomfieldsvalues tcv ON tcv.   relid=th.id INNER JOIN tblservers ts ON ts.id=th.server WHERE tp.servertype='teamspeak3' AND tc.fieldname LIKE 'Port%' AND  th.domainstatus IN ('Active','Suspended') AND tcv.fieldid = tc.id";
    $rs = full_query($sql);
    $services = [];
    while ($row = mysql_fetch_object($rs)) {
        $services[] = $row;
    }
    $secured = $server->secure?true:false;
    $secured = false;
    if( $secured){
        \SimpleTs3\Protocol\Tcp::init($serverip[0], $queryPort,$secured,$tsconfig['username'], $tsconfig['password']);
    }else{
        \SimpleTs3\Protocol\Tcp::init($serverip[0], $queryPort,$secured);
    }
    $teamspeak = new \simpleTs3\Model\Host();
    $response = $teamspeak->login($tsconfig['username'], $tsconfig['password']);
    if (!$response->error) {
        throw new \Exception('Could not connect to ' . $serverip[0] . ':' . $queryPort  . ', check server ip:port and firewall settings');
    }
    if ($response->error->id) {
        throw new \Exception('<strong>Command Error</strong><br/>' . $response->error->msg);
    }

    $servers = $teamspeak->getServerList($page);
    if ($servers->error->id) {
        throw new \Exception('<strong>Command Error</strong><br/>' . $servers->error->msg);
    }

$html .= "<form method='GET'>
             <table id='servers' class='table table-striped table-bordered table-condensed'>
             <thead>
             <TR><th>Client ID</th><TH>" .$vars['_lang']['txt_hostname'].'</TH><TH>'.$vars['_lang']['txt_ip_address'].'</TH><TH>'.$vars['_lang']['txt_port'].'</TH><TH>'.$vars['_lang']['txt_slots'].'</TH><TH>'.$vars['_lang']['txt_status'].'</TH><TH>&nbsp;</TH></TR></thead><tbody>';
             foreach ($servers->data as $server) {
                     $cid = '';
                     $sid = '';
                     foreach ($services as $s) {
                         if (($s->value == $server['virtualserver_port']) && ($s->ipaddress == implode(':', $serverip))) {
                             $cid = $s->userid;
                             $sid = $s->relid;
                         }
                     }
                     $status = $server['virtualserver_status'] == 'online' ? '<label style=\'color:green\'>online</label>' : '<label style=\'color:red\'>offline</label>';
                     $html .= "<TR><td><a href='clientsservices.php?userid=".$cid.'&id='.$sid."'>$cid</a></td><TD>".$server['virtualserver_name'].'</TD><TD>'.$serverip[0].'</TD><TD>'.$server['virtualserver_port'].'</TD><TD>'.             $server['virtualserver_maxclients'].'</TD><TD>'.$status."</TD><TD><input type='radio' name='tsport' value='".$server['virtualserver_port']."' CHECKED></TD></TR>";
             }
             $html .= "</tbody></table><div class='btn-group'>";
             $html .= '</div><div>';
             if($servers->data){
             $html .= "<input type='hidden' name='action' value='Manage'";
             $html .= "<br><input type='submit' name='vaction' value='Suspend' class='btn btn-warning' style='margin-left:5px;' >";
             $html .= "<input type='submit' name='vaction' value='Unsuspend' class='btn btn-success' style='margin-left:5px;'>";
             $html .= "<input type='submit' name='vaction' value='Delete' class='btn btn-danger' style='margin-left:5px;'>";
             $html .= "<input type='submit' name='action' value='Groups' class='btn btn-danger' style='margin-left:5px;'>";
             $html .= "<input type='hidden' name='tsip' value='".$_GET['tsip']."'>";
             }
             $html .= '</div>';
             $html .= "<input type='hidden' name='module' value='teamspeak3'>";
             $html .= '</form>';
             echo $html;
}catch(Exception $e){
    throw new \Exception($e->getMessage());
}
