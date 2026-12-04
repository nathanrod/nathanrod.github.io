 <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.23/js/jquery.dataTables.js"></script>
 <script>
     $(document).ready( function () {
         $('#perms').DataTable({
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
      <!-- <li role='presentation' class='active'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></  a></li>
      --><li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
    </ul>
 </div>

<?php


if($success){
         echo  "<div class='successbox' width='100px'>" . $success . "</div>";
     }

     if($error){
         echo  "<div class='errorbox' width='100px'>" . $error . "</div>";
     }


$serverip = explode(':', $_GET['tsip']);
             foreach ($servers as $v) {
                 if ($v->ipaddress == $_GET['tsip']) {
                     $sv = $v;
                 }
             }
             $server = \WHMCS\Database\Capsule::table('tblservers')->where('ipaddress',$serverip[0])->where("type", "teamspeak3")->first();
             $secured = $server->secure?true:false;
             if( $secured){
                 \SimpleTs3\Protocol\Tcp::init($serverip[0], $queryPort,$secured,$tsconfig['username'], $tsconfig['password']);
             }else{
                 \SimpleTs3\Protocol\Tcp::init($serverip[0], $queryPort,$secured);
             }
             $tsconfig = array(
                 'username' => $sv->username,
                 'password' => $sv->password,
                 'ipv4' => $serverip[0],
                 'qport' => $queryPort,
             );

             $group = new \simpleTs3\Model\Group($_GET['sid'], $_GET['sgid']);
             \simpleTs3\Protocol\Tcp::init($serverip[0], $queryPort);
             $group->login($tsconfig['username'], $tsconfig['password']);

             if ($group->error->id) {
                 return $group->error->msg;
             }
             $perms = $group->serverGroupPermList($_GET['sgid'], true);
             $html .= "<form method='POST'>
                 <TABLE id='perms' class='table table-striped table-bordered table-condensed'>
                 <thead>
                 <TH>Id</TH><TH>Value</TH><TH>Negated</TH><TH>Skip</TH>
                 </thead>
                 <tbody>
                 ";
            foreach ($perms->data as $perm) {
                $negated = $perm['permnegated'] ? 'CHECKED' : '';
                $skiped = $perm['permskip'] ? 'CHECKED' : '';
                $html .= '<TR><TD>'.$perm['permsid']."</TD><TD><input type='text' name='".$perm['permsid']."[value]' value='".$perm['permvalue']."'></TD><TD><input type='checkbox' ".$negated." name='".$perm['permsid']."[negated]'></      TD><TD><input type='checkbox' ".$skiped." name='".$perm['permsid']."[skip]'></TD></TR>";
            }
             $html .= "</tbody></TABLE>
                 <input type='hidden' name='sid' value='" .$_GET['sid']."'>
                 <input type='hidden' name='sgid' value='" .$_GET['sgid']."'>
                 <input type='hidden' name='tsip' value='" .$_GET['tsip']."'>
                 <input type='hidden' name='module' value='teamspeak3'>
                 <input type='hidden' name='action' value='groupperms'>
                 <input type='hidden' name='vaction' value='update'>
                 <input type='submit' value='Modify' class='btn btn-warning'>
             </form>";
echo $html;
