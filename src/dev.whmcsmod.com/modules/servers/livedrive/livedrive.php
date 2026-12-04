<?php

if (!function_exists('whmcsDecodeKey')) {
    function whmcsDecodeKey()
    {
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

require_once 'lib/livedrive.php';
require_once 'lib/license.php';

use Illuminate\Database\Capsule\Manager as Capsule;

function livedrive_ConfigOptions()
{
    $configarray = array(
        "Type" => array("Type" => "dropdown", "Options" => "Backup,Briefcase,BackupAndBriefCase,Business"),
        "Backup Capacity" => array("Type" => "dropdown", "Options" => "HalfTeraByte,OneTeraByte,OneAndAHalfTeraBytes,TwoTeraBytes,Unlimited"),
        "Briefcase Capacity" => array("Type" => "dropdown", "Options" => "HalfTeraByte,OneTeraByte,OneAndAHalfTeraBytes,TwoTeraBytes,Unlimited"),
        "Sharing" => array("Type" => "yesno", "Description" => "Indicates if the user will be sharing files."),
        "WebApps" => array("Type" => "yesno", "Description" => "Indicates if the user has the web portal enabled."),
        "Business User Capacity" => array("Type" => "dropdown", "Options" => "One,Five,Ten,TwentyFive,Fifty,OneHundred"),
        "Business Account Size" => array("Type" => "dropdown", "Options" => "OneTeraByte,TwoTeraBytes,ThreeTeraBytes,FourTeraBytes,FiveTeraBytes,SixTeraBytes,SevenTeraBytes,EightTeraBytes,NineTeraBytes,TenTeraBytes"),
    );
    return $configarray;
}

function livedrive_CreateAccount($params)
{
    try {
        $computerLimit = $params['configoptions']['Computer limit'];
        $client = new livedrive();
        $row = Capsule::table('tbladdonmodules')->where('module', 'livedrive')->where('setting', 'license')->get();
        $serviceid = $params["serviceid"];
        $results = \Whmcsmod\Livedrive\License::validate($row[0]->value);
        if ($results != 1) {
            return $results;
        }
        $row = Capsule::table('tbladdonmodules')->where('module', 'livedrive')->where('setting', 'whmcsuser')->get();
        if ($row[0]->value != 'on') {
            $params['username'] = $params['customfields']['Backup username'];
            $params['password'] = $params['customfields']['Backup password'];
        } else {
            $params['username'] = $params['clientsdetails']['email'];
        }
        $query = "CREATE TABLE `mod_livedrive` (`id` INT( 1 ) NOT NULL AUTO_INCREMENT PRIMARY KEY ,`id_service` INT(1),`id_liveserver` INT(1))";
        $sql_query = mysql_query($query);
        while ($client->checkSubdomain($params) != 1) {
            $params[customfields][subdomain] = $client->get_random_string();
            $query = "select id,relid  from tblcustomfields where fieldname='subdomain' and relid=" . $params[pid];
            $result = mysql_fetch_array(mysql_query($query));
            $query = "update tblcustomfieldsvalues set value='" . $params['customfields']['subdomain'] . "' where relid=" . $serviceid . " and fieldid=" . $result[id];
            mysql_query($query);
        }


        switch ($params['configoption1']) {
            case "Backup":
                $response = $client->addUserAccount($params);
                break;
            case "Briefcase":
                $response = $client->addUserAccount($params);
                break;
            case "BackupAndBriefCase":
                $response = $client->addUserAccount($params);
                break;
            case "Business":
                $response = $client->addBusinessAccount($params);
                break;
        }

        logModuleCall('livedrive', 'create', serialize($params), serialize($response));

        if (!$response['error']) {
            $uid = $response['value'];
            $query = "DELETE FROM mod_livedrive WHERE id_service = " . $params["serviceid"];
            mysql_query($query);
            $query = "INSERT INTO mod_livedrive(id_service,id_liveserver) VALUES (" . $params["serviceid"] . "," . $uid . ")";
            $sql_query = mysql_query($query);
            $successful = true;
            if ($params['configoptions']['NAS']) {
                $response = $client->addNasClients($uid, $params['configoptions']['NAS']);
                if (!$response['error']) {
                    $nasError = "";
                } else {
                    $nasError = "but with Nas Addon Error: " . $response['error'];
                }
            }
            if ($computerLimit) {
                $computerLimit = ($computerLimit == 'Unlimited') ? 0 : $computerLimit;
                $response = $client->setComputerLimit($uid, $computerLimit);
            }
        }
        if ($successful) {
            $result = "success";
            $query = "update tblhosting set username='" . $params['username'] . "' where id=" . $params[serviceid];
            $sql_query = mysql_query($query);
            $command = 'encryptpassword';
            $values = array('password2' => $params['password']);
            $params['password'] = localAPI($command, $values);
            $query = "update tblhosting set password='" . $params['password']["password"] . "' where id=" . $params[serviceid];
            $sql_query = mysql_query($query);
        } else {
            $result = $response['error'];
        }
        return $result;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());
        return $e->getMessage();
    }
}

function livedrive_TerminateAccount($params)
{
    try {
        $sql = "select * from  tbladdonmodules where module='livedrive' and setting='ldterminate' ORDER BY value DESC LIMIT 1";
        $query = mysql_query($sql);
        $result = mysql_fetch_assoc($query);
        $terminate = ($result['value'] == 'on')?true:false;
        if ($terminate) {
            return "Account termination is disabled";
        }
        $client = new livedrive();

        $livedrive_id = $client->getAccount($params["serviceid"]);

        if (!$livedrive_id) {
            $result = "Invalid livedrive user id";
            return $result;
        }


        $params['userId'] = $livedrive_id;


        $response = $client->terminateAccount($params);

        if (!$response) {
            $result = "ERROR: Invalid livedrive user id";
            return $result;
        }


        $query = "delete from mod_livedrive WHERE  id_service=" . $params["serviceid"];
        mysql_query($query);


        if ($response) {
            $successful = 1;
        } else {
            $error = $response;
        }



        if ($successful) {
            $result = "success";
        } else {
            $result = $error;
            ;
        }
        return $result;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function livedrive_SuspendAccount($params)
{
    try {
        $client = new livedrive();

        $livedrive_id = $client->getAccount($params["serviceid"]);
        $params['userId'] = $livedrive_id;

        if (!$livedrive_id) {
            $result = "ERROR: Invalid livedrive user id";
            return $result;
        }


        $response = $client->suspendAccount($params);

        if (!$response['error']) {
            $successful = true;
        }



        if ($successful) {
            $result = "success";
        } else {
            $result = $response['error'];
        }
        return $result;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function livedrive_UnsuspendAccount($params)
{
    try {
        $client = new livedrive();

        $livedrive_id = $client->getAccount($params["serviceid"]);
        $params['userId'] = $livedrive_id;

        if (!$livedrive_id) {
            $result = "ERROR: Invalid livedrive user id";
            return $result;
        }


        $response = $client->unsuspendAccount($params);

        if (!$response['error']) {
            $successful = true;
        }



        if ($successful) {
            $result = "success";
        } else {
            $result = $response['error'];
        }
        return $result;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function livedrive_ChangePassword($params)
{
    try {
        $client = new livedrive();
        $livedrive_id = $client->getAccount($params["serviceid"]);
        $params['userId'] = $livedrive_id;
        $sql = "select * from  tbladdonmodules where module='livedrive' and setting='whmcsuser' ORDER BY value DESC LIMIT 1";
        $query = mysql_query($sql);
        $result = mysql_fetch_assoc($query);

        if ($result['value'] != 'on') {
            $params['username'] = $params['customfields']['Backup username'];
            $params['password'] = $params['customfields']['Backup password'];
        } else {
            $params['username'] = $params['clientsdetails']['email'];
        }

        $response = $client->changeAccountPassword($params);
        $serviceid = $params["serviceid"];
        if (!$response['error']) {
            $query = "select id,relid  from tblcustomfields where fieldname='Backup password' and relid=" . $params[pid];
            $result = mysql_fetch_array(mysql_query($query));
            $query = "update tblcustomfieldsvalues set value='" . $params['password'] . "' where relid=" . $serviceid . " and fieldid=" . $result[id];
            mysql_query($query);
            $successful = true;
        }



        if ($successful) {
            $result = "success";
        } else {
            $result = $response['error'];
        }
        return $result;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function livedrive_ChangePackage($params)
{
    try {
        $plan = $params['configoption1']; //plan to be upgraded
        $computerLimit = $params['configoptions']['Computer limit'];
        $client = new livedrive();
        $livedrive_id = $client->getAccount($params["serviceid"]);
        $params['userId'] = $livedrive_id;

        if (!$livedrive_id) {
            $result = "Invalid livedrive user id";
            return $result;
        }

        $user = $client->getUser($livedrive_id); //current livedrive user

        switch ($user['type']) {
        case "Backup":

            if ($plan == 'BackupAndBriefCase') {
                $response = $client->upgradeAccount($params);
            } elseif ($plan == 'Backup') {
            } else {
                $response['error'] = "Can't upgrade Backup to $plan accounts";
            }

            break;

        case "Briefcase":
            if ($plan == 'BackupAndBriefCase') {
                $response = $client->addBackup($params);
                if (!$response['error']) {
                    $response = $client->upgradeAccount($params);
                }
            } elseif ($plan == 'Briefcase') {
                $response = $client->upgradeAccount($params);
            } else {
                $response['error'] = "Can't upgrade Briefcase to $plan accounts";
            }
            break;

        case "Pro Suite":
            if ($plan == 'BackupAndBriefcase') {
                $response = $client->upgradeAccount($params);
            } else {
                $response['error'] = "Can't upgrade BackupAndBriefcase to $plan accounts";
            }
            break;

        case "Business":
            if ($plan != 'Business') {
                $response['error'] = "Can't upgrade Business to $plan accounts";
            } else {
        }
            break;
    }


        if (!$response['error']) {
            $successful = true;
        }

        if ($successful) {
            if ($computerLimit) {
                $computerLimit = ($computerLimit == 'Unlimited') ? 0 : $computerLimit;
                $client->setComputerLimit($livedrive_id, $computerLimit);
            }

            if ($params['configoptions']['NAS']) {
                $client->addNasClients($livedrive_id, $params['configoptions']['NAS']);
            }

            $result = "success";
        } else {
            $result = $response['error'];
        }

        return $result;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function livedrive_AdminServicesTabFields($params)
{
    try {
        $client = new livedrive();
        $livedrive_id = $client->getAccount($params["serviceid"]);

        $fieldsarray = array(
        'Livedrive user id' => '<input type="text" name="modulefields[0]" size="10" value="' . $livedrive_id . '" />'
    );
        return $fieldsarray;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function livedrive_AdminServicesTabFieldsSave($params)
{
    try {
        $client = new livedrive();
        $livedrive_id = $client->getAccount($params["serviceid"]);
        if ($livedrive_id) {
            Capsule::table('mod_livedrive')->where('id_service', $params['serviceid'])->update(['id_liveserver' => $_POST['modulefields'][0]]);
        } else {
            if ($_POST['modulefields'][0]) {
                Capsule::table('mod_livedrive')->insert(['id_liveserver' => $_POST['modulefields'][0],'id_service' =>  $params['serviceid']]);
            }
        }
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}

function livedrive_ClientArea($params)
{
    try {
        $values = array();
        $values['vars'] = array();
        if ($params['customfields']['Backup username']) {
            $values['vars']['username'] = $params['customfields']['Backup username'];
        } else {
            $values['vars']['username'] = $params['username'];
        }

        if ($params['customfields']['Backup password']) {
            $values['vars']['password'] = $params['customfields']['Backup password'];
        } else {
            $values['vars']['password'] = $params['password'];
        }

        $sql = "select * from  tbladdonmodules where module='livedrive' and setting='lddomain' ORDER BY value DESC LIMIT 1";
        $query = mysql_query($sql);
        $result = mysql_fetch_assoc($query);

        $values['vars']['subdomain'] = $params['customfields']['subdomain'];

        if ($result['value'] == "") {
            $values['vars']['resellerDomain'] = "livedrive.com";
        } else {
            $values['vars']['resellerDomain'] = $result['value'];
        }

       
        $client = new livedrive();
    
        $livedrive_id = $client->getAccount($params["serviceid"]);
        if ($params['configoption1']=='Business') {
            $values['vars']['user'] = $client->getBusinessUser($livedrive_id);
        } else {
            $values['vars']['user'] = $client->getUser($livedrive_id);
        }
        $values['vars']['loginhash'] = md5($client->apikey);
        return $values;
    } catch (Exception $e) {
        logModuleCall('livedrive', __FUNCTION__, $params, $e->getMessage());
        return $e->getMessage();
    }
}
