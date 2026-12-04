<div class='licensinglinksbar' style="margin-bottom:10px;">
   <ul class='nav nav-pills'>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
     <li role='presentation' class="active"><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
     <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
     <!--<li role='presentation' class='active'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></ a></li>
     --><li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
   </ul>
</div>


<?php

try{
             $teamspeak->login($tsconfig['username'], $tsconfig['password']);
             if ($teamspeak->error->id) {
                 return $teamspeak->error->msg;
             }
             $port = $_GET['tsport'];
             $sid = $teamspeak->getServerIdByPort($port);
             $group = new \simpleTs3\Model\Group($sid);
             $groups = $group->getGroupList();
             $html .= "<form method='GET'>
                 <TABLE class='table table-striped table-bordered table-condensed'>
                 <TH>Id</TH><TH>Name</TH><TH>&nbsp;</TH>
             ";
             foreach ($groups->data as $group) {
                 if ($group['type'] == 1) {
                     $html .= '<TR><TD>'.$group['sgid'].'</TD><TD>'.$group['name']."</TD><TD><input type='radio' name='sgid' value='".$group['sgid']."' CHECKED></TD></TR>";
                 }
             }
             $html .= "</TABLE>
             <input type='hidden' name='sid' value='" .$sid."'>
             <input type='hidden' name='tsip' value='" .$_GET['tsip']."'>
             <input type='hidden' name='module' value='teamspeak3'>
             <input type='hidden' name='action' value='groupperms'>
             <input type='submit' value='Permissions' class='btn btn-warning'>
             </form>";
echo $html;
}catch(Exception $e){
    throw new Exception($e->getMessage());
}
