<?php

// @ioncube.dk https://cp.whmcsmod.com/ad.php -> "__WHMCSMOD__OK__"
                 

namespace WHMCS\Module\Addon\Teamspeak3\Admin;

class Controller{
    public function index( $vars ){
        try {
             $modulelink = $vars['modulelink'];
             $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
             $settings = [];
             foreach($rows as $row){
                 $settings[$row->name] = $row->value;
             }
             require dirname(__FILE__).'/../../templates/admin/home.php';
         } catch (\Exception $e) {
             logModuleCall('Teamspeak', 'Home', $vars, $e->getMessage());
         }

    }
    
    public function settings( $vars ){
         try {
              $modulelink = $vars['modulelink'];
              $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
              $settings = [];
              foreach($rows as $row){
                  $settings[$row->name] = $row->value;
              }
              if( !isset($settings['minport']) ){
                  $settings['minport'] = 9000;
              }
              if( !isset($settings['maxport']) ){
                  $settings['maxport'] = 9999;
              }

              require dirname(__FILE__).'/../../templates/admin/settings.php';
          } catch (\Exception $e) {
              logModuleCall('Teamspeak', 'Settings', $vars, $e->getMessage());
          }

     }


    public function savesettings($vars){
        foreach( $_POST as $k => $v){
            \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->updateOrInsert(
                [
                    'name' => $k
                ],
                [
                    'value' => $v
                ]
            );
        }
        header("Location: addonmodules.php?module=teamspeak3&action=settings&success=1");
        die();
    }

    public function tsdnssettings( $vars ){
          try {
               $modulelink = $vars['modulelink'];
               $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
               $settings = [];
               foreach($rows as $row){
                   $settings[$row->name] = $row->value;
               }
               require dirname(__FILE__).'/../../templates/admin/tsdnssettings.php';
           } catch (\Exception $e) {
               logModuleCall('Teamspeak', 'Settings', $vars, $e->getMessage());
           }

    }

    public function savetsdnssettings($vars){
         if( !isset($_POST['cloudflare']) ){
             $_POST['cloudflare'] = 0;
         }else{
             $_POST['cloudflare'] = 1;
         }   
         if( !isset($_POST['enable_tsdns']) ){
              $_POST['enable_tsdns'] = 0;
          }else{
              $_POST['enable_tsdns'] = 1;
          }

         if( !isset($_POST['tsdns']) ){
              $_POST['tsdns'] = 0;
          }else{
              $_POST['tsdns'] = 1;
          }



         foreach( $_POST as $k => $v){
             \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->updateOrInsert(
                 [
                     'name' => $k
                 ],
                 [
                     'value' => $v
                 ]
             );
         }
         header("Location: addonmodules.php?module=teamspeak3&action=tsdnssettings&success=1");
         die();
    }

    public function servers($vars){
        try {
            $modulelink = $vars['modulelink'];
            $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
            $settings = [];
            foreach($rows as $row){
                $settings[$row->name] = $row->value;
            }
            $settings['tsdns_api_url'] = trim( $vars['tsdns_api_url'],'/');
            if( stripos($settings['tsdns_api_url'],'http') === false ){
                $settings['tsdns_api_url'] = 'http://' . $settings['tsdns_api_url'];
            }
            if ($results = teamspeak3_validate_license($settings['tslicense']) != 1) {
                throw new \Exception("Module license invalid");
            }

            $servers = [];
            $serverList = [];
            $serverList = \WHMCS\Database\Capsule::table('tblservers')->where('type','teamspeak3')->get();
            foreach ($serverList as $server) {
                $command = 'decryptpassword';
                $values = array('password2' => $server->password);
                $apicall = localAPI($command, $values);
                $server->password = $apicall['password'];
                $servers[] = $server;
            }
            require dirname(__FILE__).'/../../templates/admin/manage.php';
          } catch (\Exception $e) {
              logModuleCall('Teamspeak', 'Manage servers', $vars, $e->getMessage());
              require dirname(__FILE__).'/../../templates/error.php';
          }
    }

    public function manage($vars){
         try {
             $modulelink = $vars['modulelink'];
             $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
             $settings = [];
             foreach($rows as $row){
                 $settings[$row->name] = $row->value;
             }
             $settings['tsdns_api_url'] = trim( $vars['tsdns_api_url'],'/');
             if( stripos($settings['tsdns_api_url'],'http') === false ){
                 $settings['tsdns_api_url'] = 'http://' . $settings['tsdns_api_url'];
             }
             if ( teamspeak3_validate_license($settings['tslicense']) != 1) {
                 throw new \Exception("Module license invalid");
             }
             $servers = [];
             $serverList = [];
             $serverList = \WHMCS\Database\Capsule::table('tblservers')->where('type','teamspeak3')->get();
             foreach ($serverList as $server) {
                 $command = 'decryptpassword';
                 $values = array('password2' => $server->password);
                 $apicall = localAPI($command, $values);
                 $server->password = $apicall['password'];
                 $servers[] = $server;
             }
              $serverip = explode(':', $_GET['tsip']);
               foreach ($servers as $v) {
                    if ($v->ipaddress == $_GET['tsip']) {
                        $sv = $v;
                    }
                }
                $server = \WHMCS\Database\Capsule::table('tblservers')->where('ipaddress',$serverip[0])->where("type", "teamspeak3")->first();
                if($server->port){
                    $queryPort = $server->port;
                }else{
                    if($server->secure){
                        $queryPort = 10022;
                     }else{
                         $queryPort = 10011;
                     }
                }
              $tsconfig = array(
                  'username' => $sv->username,
                  'password' => $sv->password,
                  'ipv4' => $serverip[0],
                  'qport' => $queryPort,
              );
              if(isset($_REQUEST['vaction'])){
                  switch( $_REQUEST['vaction'] ){
                      case 'Suspend':
                          $teamspeak = new \simpleTs3\Model\Host();
                          \simpleTs3\Protocol\Tcp::init($serverip[0], $queryPort);
                          $teamspeak->login($tsconfig['username'], $tsconfig['password']);
                          if ($teamspeak->error->id) {
                              throw new \Exception($teamspeak->error->msg);
                          }
                          $port = $_GET['tsport'];
                          $sid = $teamspeak->getServerIdByPort($port);
                          $response = $teamspeak->stopServer($sid);
                          if (!$response->error->id) {
                             $success = "<strong>Command Success</strong><br />Virtual server disabled";
                          } else {
                              $error = '<strong>Command Error</strong><br />'.$response->error->msg;
                          }
                          break;
                    case 'Unsuspend':
                          $teamspeak = new \simpleTs3\Model\Host();
                          \simpleTs3\Protocol\Tcp::init($serverip[0], $queryPort);
                          $teamspeak->login($tsconfig['username'], $tsconfig['password']);
                          if ($teamspeak->error->id) {
                              return $teamspeak->error->msg;
                          }
                          $port = $_GET['tsport'];
                          $sid = $teamspeak->getServerIdByPort($port);
                          $response = $teamspeak->startServer($sid);
                          if (!$response->error->id) {
                              $success = "<strong>Command Success</strong><br />Virtual server enabled";
                          } else {
                              $error = "<strong>Command Error</strong><br />".$response->error->msg;
                        }
                        break;
                    case 'Delete':
                        $teamspeak = new \simpleTs3\Model\Host();
                        \simpleTs3\Protocol\Tcp::init($serverip[0], $queryPort);
                        $teamspeak->login($tsconfig['username'], $tsconfig['password']);
                        if ($teamspeak->error->id) {
                            return $teamspeak->error->msg;
                        }
                        $port = $_GET['tsport'];
                        $sid = $teamspeak->getServerIdByPort($port);
                        $response = $teamspeak->deleteServer($sid);
                        if (!$response->error->id) {
                            $success = "<strong>Command Success</strong><br />Virtual server deleted";
                        } else {
                            $error = "<strong>Command Error</strong><br />".$response->error->msg;
                        }
                        break;
                  }
              }
             require dirname(__FILE__).'/../../templates/admin/servers.php';
           } catch (\Exception $e) {
               logModuleCall('Teamspeak', 'Manage servers', $vars, $e->getMessage());
               require dirname(__FILE__).'/../../templates/error.php';
           }
     }


    public function license( $vars ){
           try {
                $modulelink = $vars['modulelink'];
                $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                $settings = [];
                foreach($rows as $row){
                    $settings[$row->name] = $row->value;
                }
                if ( teamspeak3_validate_license($settings['tslicense']) != 1) {
                    $isValidLicense = false;
                }else{
                    $isValidLicense = true;
                }
                require dirname(__FILE__).'/../../templates/admin/license.php';
            } catch (\Exception $e) {
                logModuleCall('Teamspeak', 'Settings', $vars, $e->getMessage());
            }

     }

    public function savelicensesettings($vars){
          foreach( $_POST as $k => $v){
              \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->updateOrInsert(
                  [
                      'name' => $k
                  ],
                  [
                      'value' => $v
                  ]
              );
          }
          header("Location: addonmodules.php?module=teamspeak3&action=license&success=1");
          die();
     }

    public function groups( $vars ){
         try {
              $modulelink = $vars['modulelink'];
              $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
              $settings = [];
              foreach($rows as $row){
                  $settings[$row->name] = $row->value;
              }
              $settings['tsdns_api_url'] = trim( $vars['tsdns_api_url'],'/');
              if( stripos($settings['tsdns_api_url'],'http') === false ){
                 $settings['tsdns_api_url'] = 'http://' . $settings['tsdns_api_url'];
              }
              if ($results = teamspeak3_validate_license($settings['tslicense']) != 1) {
                 throw new \Exception("Module license invalid");
              }
             $servers = [];
             $serverList = [];
             $serverList = \WHMCS\Database\Capsule::table('tblservers')->where('type','teamspeak3')->get();
             foreach ($serverList as $server) {
                 $command = 'decryptpassword';
                 $values = array('password2' => $server->password);
                 $apicall = localAPI($command, $values);
                 $server->password = $apicall['password'];
                 $servers[] = $server;
             }

              $serverip = explode(':', $_GET['tsip']);
               foreach ($servers as $v) {
                    if ($v->ipaddress == $_GET['tsip']) {
                        $sv = $v;
                    }
                }
                $server = \WHMCS\Database\Capsule::table('tblservers')->where('ipaddress',$serverip[0])->where("type", "teamspeak3")->first();
                if($server->port){
                    $queryPort = $server->port;
                }else{
                    if($server->secure){
                        $queryPort = 10022;
                     }else{
                         $queryPort = 10011;
                     }
                }

              $tsconfig = array(
                  'username' => $sv->username,
                  'password' => $sv->password,
                  'ipv4' => $serverip[0],
                  'qport' => $queryPort,
              );
              $teamspeak = new \simpleTs3\Model\Host();
              $secured = $server->secure?true:false;
              $secured = false;
              if( $secured){
                  \SimpleTs3\Protocol\Tcp::init($serverip[0], $queryPort,$secured,$tsconfig['username'], $tsconfig['password']);
              }else{
                  \SimpleTs3\Protocol\Tcp::init($serverip[0], $queryPort,$secured);
              }

             require dirname(__FILE__).'/../../templates/admin/groups.php';
          } catch (\Exception $e) {
              logModuleCall('Teamspeak', 'Groups', $vars, $e->getMessage());
          }

     }


    public function groupperms( $vars ){
          try {
               $modulelink = $vars['modulelink'];
               $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
               $settings = [];
               foreach($rows as $row){
                   $settings[$row->name] = $row->value;
               }
               $settings['tsdns_api_url'] = trim( $vars['tsdns_api_url'],'/');
               if( stripos($settings['tsdns_api_url'],'http') === false ){
                  $settings['tsdns_api_url'] = 'http://' . $settings['tsdns_api_url'];
               }
               if ($results = teamspeak3_validate_license($settings['tslicense']) != 1) {
                  throw new \Exception("Module license invalid");
               }
               $servers = [];
              $serverList = [];
              $serverList = \WHMCS\Database\Capsule::table('tblservers')->where('type','teamspeak3')->get();
              foreach ($serverList as $server) {
                  $command = 'decryptpassword';
                  $values = array('password2' => $server->password);
                  $apicall = localAPI($command, $values);
                  $server->password = $apicall['password'];
                  $servers[] = $server;
              }

              $serverip = explode(':', $_GET['tsip']);
              foreach ($servers as $v) {
                   if ($v->ipaddress == $_GET['tsip']) {
                       $sv = $v;
                   }
               }
               $server = \WHMCS\Database\Capsule::table('tblservers')->where('ipaddress',$serverip[0])->where("type", "teamspeak3")->first();
               if($server->port){
                   $queryPort = $server->port;
               }else{
                   if($server->secure){
                       $queryPort = 10022;
                    }else{
                        $queryPort = 10011;
                    }
               }

              if(isset($_REQUEST['vaction'])){
                   switch( $_REQUEST['vaction'] ){
                       case 'update':
                           $serverip = explode(':', $_POST['tsip']);
                           $tsconfig = array(
                               'username' => $sv->username,
                               'password' => $sv->password,
                               'ipv4' => $serverip[0],
                               'qport' => $queryPort,
                           );
                           $group = new \simpleTs3\Model\Group($_POST['sid'], $_POST['sgid']);
                           \simpleTs3\Protocol\Tcp::init($serverip[0], $queryPort);
                           $group->login($tsconfig['username'], $tsconfig['password']);
                           $perms = array();
                           foreach ($_POST as $k => $v) {
                               if (substr($k, 0, 1) == 'i' || substr($k, 0, 1) == 'b') {
                                   $v['skip'] = isset($v['skip']) ? 1 : 0;
                                   $v['negated'] = isset($v['negated']) ? 1 : 0;
                                   $perms[$k] = $v;
                               }
                           }
                           $response = $group->serverGroupAddPermList($_POST['sgid'], $perms);
                           if (!$response->error->id) {
                              $success = "<strong>Command Success</strong><br />Permissions changed";
                           } else {
                              $error = "<strong>Command Error</strong><br />".$response->error->msg;
                           }
                           break;
                   }
               }

               require dirname(__FILE__).'/../../templates/admin/groupspermissions.php';
           } catch (\Exception $e) {
               logModuleCall('Teamspeak', 'Groups', $vars, $e->getMessage());
           }

      }



      public function security( $vars ){
          try {
               $modulelink = $vars['modulelink'];
               $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
               $settings = [];
               foreach($rows as $row){
                   $settings[$row->name] = $row->value;
               }
               $settings['tsdns_api_url'] = trim( $vars['tsdns_api_url'],'/');
               if( stripos($settings['tsdns_api_url'],'http') === false ){
                  $settings['tsdns_api_url'] = 'http://' . $settings['tsdns_api_url'];
               }
               if ($results = teamspeak3_validate_license($settings['tslicense']) != 1) {
                  throw new \Exception("Module license invalid");
               }
               $servers = [];
              $serverList = [];
              $serverList = \WHMCS\Database\Capsule::table('tblservers')->where('type','teamspeak3')->get();
              foreach ($serverList as $server) {
                  $command = 'decryptpassword';
                  $values = array('password2' => $server->password);
                  $apicall = localAPI($command, $values);
                  $server->password = $apicall['password'];
                  $servers[] = $server;
              }

               $serverip = explode(':', $_GET['tsip']);
             foreach ($servers as $v) {
                 if ($v->ipaddress == $_GET['tsip']) {
                     $sv = $v;
                 }
             }
             $server = \WHMCS\Database\Capsule::table('tblservers')->where('ipaddress',$serverip[0])->where("type", "teamspeak3")->first();
             $queryPort = $server->port?$server->port:'10011';
             if($server->secure){
                 $queryPort = 10022;
             }
             $tsconfig = array(
                 'username' => $sv->username,
                 'password' => $sv->password,
                 'ipv4' => $serverip[0],
                 'qport' => $queryPort,
             );

             $teamspeak = new \simpleTs3\Model\Host();
             \simpleTs3\Protocol\Tcp::init($serverip[0], $queryPort);
             $auth = $teamspeak->login($tsconfig['username'], $tsconfig['password']);
             if ($auth->error->id) {
                 throw new \Exception($auth->error->msg);
             }
             $version = $teamspeak->getVersion();
             if (!$version->data) {
                  throw new \Exception("<strong>" .$LANG['connect_error'].' (' . $serverip[0] . ':' . $queryPort);
              }
             $masterVersion = \simpleTs3\Model\Update::getMasterVersion();
             if ($version->data[0]['build'] >= $masterVersion[3]['build']) {
                 $success = "<div class='alert alert-success'><strong>".$LANG['txt_server_version'].' ('.$version->data[0]['version'].'): </strong>  '.$LANG['txt_up_to_date'].'</div>';
             } else {
                 $error = "<div class='alert alert-error'><strong>".$LANG['txt_server_version'].'  ('.$version->data[0]['version'].'): </strong>  '.$LANG['txt_outdated'].' ('.$masterVersion[3]['version'].')</div>';
             }
             $servers = $teamspeak->getServerList();
               require dirname(__FILE__).'/../../templates/admin/security.php';
           } catch (\Exception $e) {
               logModuleCall('Teamspeak', 'Security', $vars, $e->getMessage());
           }

      }

      public function listcloudflarezones($vars){
           try {
                $modulelink = $vars['modulelink'];
                $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                $settings = [];
                foreach($rows as $row){
                    $settings[$row->name] = $row->value;
                }
                if ($results = teamspeak3_validate_license($settings['tslicense']) != 1) {
                    throw new \Exception("Module license invalid");
                }
                require dirname(__FILE__).'/../../templates/admin/cfzones.php';
            } catch (\Exception $e) {
                logModuleCall('Teamspeak', 'Cloudflare zones', $vars, $e->getMessage());
            }
      }

      public function import($vars){
          try{
                 $modulelink = $vars['modulelink'];
                 $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                 $settings = [];
                 foreach($rows as $row){
                     $settings[$row->name] = $row->value;
                 }
                 $zoneIdentifier = 0;
                 $cloudflare = new \Cloudflare\Zone($settings['cloudflareEmail'], $settings['cloudflareApiKey']);
                 $tsdnsDomain = $settings['tsdns_domain'];
                 $tsdnsDomainIpv4 = $settings['tsdns_domain_ip'];
                 $zones = $cloudflare->zones();
                 foreach( $zones->result as $zone ){
                     if( $zone->name == $tsdnsDomain ){
                         $zoneIdentifier = $zone->id;
                     }
                 }
                 $tsdnsClient = new \Tsdns\Server( $settings['tsdns_api_url'], $settings['tsdns_api_key']);
                 $request = $tsdnsClient->getZones();
                 $zones = json_decode( $request->body );
                 $dns = new Cloudflare\Zone\Dns($settings['cloudflareEmail'], $settings['cloudflareApiKey']);
                 foreach( $zones->message as $zone ){
                     $target = explode(':',$zone->target);
                     $request = $dns->create($zoneIdentifier, 'A', $zone->zone . ".", $target['0'], 86400,false);
                     $data = ['name' => $zone->zone . ".", 'weight' => 0,'priority' => 5,'target' =>$zone->zone,'service' => '_ts3','proto' => '_udp','port' => $target[1],'ttl' =>   86400];
                     $request = $dns->create($zoneIdentifier, 'SRV', $zone->zone . "." ,'ts3.example.com.', 86400,false,5,$data);
                 }
                 echo "<div class='successbox'>Imported successfully</div>";
           }catch (Exception $e ){
               logModuleCall('Teamspeak', 'Cloudflare', $settings, $e->getMessage());
               echo "<div class='errorbox'>Import error: " . $e->getMessage(). "</div>";
           }

      }

      public function listzones($vars){
             $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
             $settings = [];
             foreach($rows as $row){
                 $settings[$row->name] = $row->value;
             }

             if ($results = teamspeak3_validate_license($settings['tslicense']) != 1) {
                 throw new \Exception("Module license invalid");
             }
             try {
                 $modulelink = $vars['modulelink'];
                 $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                 $settings = [];
                 foreach($rows as $row){
                     $settings[$row->name] = $row->value;
                 }
                 require dirname(__FILE__).'/../../templates/admin/tsdnszones.php';
             } catch (\Exception $e) {
                 logModuleCall('Teamspeak', 'TSDNS Zones', $vars, $e->getMessage());
             }
       }

       public function editzone($vars){
              $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
              $settings = [];
              foreach($rows as $row){
                  $settings[$row->name] = $row->value;
              }

              if ($results = teamspeak3_validate_license($settings['tslicense']) != 1) {
                  throw new \Exception("Module license invalid");
              }
              try {
                  $modulelink = $vars['modulelink'];
                  $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                  $settings = [];
                  foreach($rows as $row){
                      $settings[$row->name] = $row->value;
                  }
                  try{
                      $tsdnsClient = new \Tsdns\Server( $settings['tsdns_api_url'], $settings['tsdns_api_key']);
                      $request = $tsdnsClient->getZones();
                      $zones = json_decode( $request->body );
                      $zone = 0;
                      foreach( $zones->message as $z ){
                          if( $z->id == $_GET['zid'] ){
                              $zone = $z;
                          }
                      }
                  }catch(Exception $e){
                      echo $e->getMessage();
                  }

                  require dirname(__FILE__).'/../../templates/admin/editzone.php';
              } catch (\Exception $e) {
                  logModuleCall('Teamspeak', 'TSDNS Zones', $vars, $e->getMessage());
              }
       }


       public function editcfzone($vars){
             try {
                  $modulelink = $vars['modulelink'];
                  $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                  $settings = [];
                  foreach($rows as $row){
                      $settings[$row->name] = $row->value;
                  }
                  $data = unserialize(base64_decode( $_REQUEST['zone-id']));
                  $dns = new \Cloudflare\Zone\Dns($settings['cloudflareEmail'], $settings['cloudflareApiKey']);
                  $records = $dns->list_records($data->zone_id,'CNAME',null,null,null,1,1000);
                  $cnameId = 0;
                  foreach( $records->result as $record ){
                      if($record->name == $data->data->name){
                          $cnameId = $record->id;
                      }
                  }

                  require dirname(__FILE__).'/../../templates/admin/editcfzone.php';
              } catch (\Exception $e) {
                  logModuleCall('Teamspeak', 'TSDNS Zones', $vars, $e->getMessage());
              }
        }

        public function savecfzone($vars){
              try {
                   $modulelink = $vars['modulelink'];
                   $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                   $settings = [];
                   foreach($rows as $row){
                       $settings[$row->name] = $row->value;
                   }
                   $dns = new \Cloudflare\Zone\Dns($settings['cloudflareEmail'], $settings['cloudflareApiKey']);
                   $dns->delete_record($_REQUEST['zone-identifier'],$_REQUEST['cname-identifier']);
                   $dns->delete_record($_REQUEST['zone-identifier'],$_REQUEST['record-identifier']);
                   $request = $dns->create($_REQUEST['zone-identifier'], 'CNAME', $_REQUEST['target'] . ".", $_REQUEST['zone']  . ".", 86400, false);
                   $data = ['name' => $_REQUEST['target'] . ".", 'weight' => 0,'priority' => 5,'target' =>$_REQUEST['target'],'service' => '_ts3','proto' => '_udp','port' => (int)$_REQUEST['port'],'ttl' => 86400];
                   $request = $dns->create($_REQUEST['zone-identifier'], 'SRV', $_REQUEST['target'] . ".", $_REQUEST['target'], 86400, false, 5, $data);
                   header('Location: addonmodules.php?module=teamspeak3&action=listcloudflarezones');
                   die();
              } catch (\Exception $e) {
                   logModuleCall('Teamspeak', 'TSDNS Zones', $vars, $e->getMessage());
               }
         }

        public function savezone($vars){
            try {
                 $modulelink = $vars['modulelink'];
                 $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                 $settings = [];
                 foreach($rows as $row){
                     $settings[$row->name] = $row->value;
                 }

                 $tsdnsClient = new \Tsdns\Server($settings['tsdns_api_url'], $settings['tsdns_api_key']);
                 $tsdnsClient->deleteZone($_POST['ozone']);
                 $tsdnsClient->addZone($_POST['zone'], $_POST['target']);
                 header('Location: addonmodules.php?module=teamspeak3&action=listzones');
                 die();
            } catch (\Exception $e) {
                logModuleCall('Teamspeak', 'TSDNS Zones', $vars, $e->getMessage());
            }
        }

        public function deletezone($vars){
             try {
                  $modulelink = $vars['modulelink'];
                  $rows =  \WHMCS\Database\Capsule::table('mod_teamspeak_settings')->get();
                  $settings = [];
                  foreach($rows as $row){
                      $settings[$row->name] = $row->value;
                  }
                  $tsdnsClient = new \Tsdns\Server($settings['tsdns_api_url'], $settings['tsdns_api_key']);
                  $request = $tsdnsClient->getZones();
                  $zones = json_decode($request->body);
                  $zone = 0;
                  foreach ($zones->message as $z) {
                     if ($z->id == $_GET['zid']) {
                         $zone = $z;
                     }
                  }
                  if ($zone) {
                     $tsdnsClient->deleteZone($zone->zone);
                  }

                  header('Location: addonmodules.php?module=teamspeak3&action=listzones');
                  die();
             } catch (\Exception $e) {
                 logModuleCall('Teamspeak', 'TSDNS Zones', $vars, $e->getMessage());
             }
         }

}


