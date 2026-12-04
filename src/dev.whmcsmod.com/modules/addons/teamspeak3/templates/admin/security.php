<?php

foreach ($servers->data as $sv) {
                 $group = new \simpleTs3\Model\Group($sv['virtualserver_id']);
                 $groups = $group->getGroupList();
                 $templatePermErrors = array();
                 foreach ($groups->data as $v) {
                     if ($v['type'] == 0) {
                         $perms = $group->serverGroupPermList($v['sgid'], true);
                         $permsArray = array('b_virtualserver_modify_maxclients', 'i_needed_modify_power_virtualserver_modify_maxclients', 'b_virtualserver_modify_ft_quotas', 'b_virtualserver_modify_port');
                         foreach ($perms->data as $k) {
                             if ((in_array($k['permsid'], $permsArray) && $k['permvalue'] == 1)) {
                                 $templatePermErrors[] = array('id' => $v['sgid'], 'name' => $v['name'], 'permid' => $k['permsid'], 'sid' => $sv['virtualserver_id']);
                             }
                         }
                     }
                 }
                 break;
             }
             if ($templatePermErrors) {
                 $html .= "<div class='alert alert-error'><strong>".sprintf($LANG['security_warning_message'], count($templatePermErrors)).'</strong></div>';
                 foreach ($templatePermErrors as $k) {
                     $html .= "
                       <form method = 'POST'>
                       <div class = 'alert alert-error'>
                       <span style='display:block;width:550px;float:left;font-weight:bold;'>Group id " .$k['id'].' name '.$k['name'].' with permission '.$k['permid']."</span>
                       <input type='hidden' name='sgid' value='".$k['id']."'>
                       <input type='hidden' name='permid' value='".$k['permid']."'>
                       <input type='hidden' name='action' value = 'pfix'>
                       <input type='hidden' name='tsip' value = '" .$_GET['tsip']."'>
                       <input type='hidden' name='module' value='teamspeak3'>
                       <input type='hidden' name='sid' value='".$k['sid']."'>
                       <input type='submit' value='Fix' class='btn btn-success' style='margin-left:10px;'>
                       </div>
                       </form>";
                 }
             } else {
                 $html .= "<div class='alert alert-success'><strong>".$LANG['message_no_permission_issues'].'</strong></div>';
             }

echo $html;
