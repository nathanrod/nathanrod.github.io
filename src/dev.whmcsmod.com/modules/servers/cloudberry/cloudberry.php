<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

require_once dirname(__FILE__) . '/vendor/autoload.php';

if (!class_exists('Requests')) {
    // Client area ignores autoload
    require_once 'vendor/rmccue/requests/library/Requests.php';
    require_once 'vendor/rmccue/requests/library/Requests/Hooker.php';
    require_once 'vendor/rmccue/requests/library/Requests/Cookie/Jar.php';
    require_once 'vendor/rmccue/requests/library/Requests/Cookie.php';
    require_once 'vendor/rmccue/requests/library/Requests/Hooks.php';
    require_once 'vendor/rmccue/requests/library/Requests/IRI.php';
    require_once 'vendor/rmccue/requests/library/Requests/IDNAEncoder.php';
    require_once 'vendor/rmccue/requests/library/Requests/Exception.php';
    require_once 'vendor/rmccue/requests/library/Requests/Transport.php';
    require_once 'vendor/rmccue/requests/library/Requests/Transport/cURL.php';
    require_once 'vendor/rmccue/requests/library/Requests/Response.php';
    require_once 'vendor/rmccue/requests/library/Requests/Utility/CaseInsensitiveDictionary.php';
    require_once 'vendor/rmccue/requests/library/Requests/Response/Headers.php';
}
 
require_once 'lib/Cloudberry/Provider.php';
require_once 'lib/Cloudberry/Packages.php';
require_once 'lib/Cloudberry/Users.php';
require_once 'lib/Cloudberry/Licenses.php';
require_once 'lib/Cloudberry/Destinations.php';
require_once 'lib/Cloudberry/Accounts.php';
require_once 'lib/Cloudberry/Builds.php';

if (!class_exists('\Whmcsmod\Cloudberry\License')) {
    require_once 'lib/Whmcsmod/License.php';
}

use Illuminate\Database\Capsule\Manager as Capsule;

function cloudberry_ConfigOptions()
{
    $rs = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->where('setting', 'cbusername');
    $row = $rs->get();
    $username = $row[0]->value;
    $rs = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->where('setting', 'cbpassword');
    $row = $rs->get();
    $password = $row[0]->value;
    $rs = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->where('setting', 'whmcsusername');
    $row = $rs->get();
    $whmcsusername = $row[0]->value;
    $rs = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->where('setting', 'ssl');
    $row = $rs->first();
    $ssl = $row->value;
    $secured = $ssl?true:false;
    $auth = new \Cloudberry\Provider($username, $password,$secured);
    $request = $auth->getToken();
    $token = $request->access_token;
    $request = new \Cloudberry\Packages($token,$secured);
    $storageLimits = $request->getPackages();
    $request = new \Cloudberry\Destinations($token,$secured);
    $destinations = $request->getDestinations();
    $request = new \Cloudberry\Accounts($token,$secured);
    $storageAccounts = $request->getAccounts();
    $storageList = array();
    $destinationList = array();
    foreach ($storageAccounts as $k => $v) {
        $storageList[] = $v->DisplayName;
    }
    foreach ($storageLimits as $k => $v) {
        $limitsList[] = $v->Name;
    }
    foreach ($destinations as $k => $v) {
        $destinationList[] = $v->Destination;
    }

    $configarray = array(
        'Storage account' => array('Type' => 'dropdown', 'Options' => implode(',', $storageList)),
        'Storage limit' => array('Type' => 'dropdown', 'Options' => implode(',', $limitsList)),
        'Destination' => array('Type' => 'dropdown', 'Options' => implode(',', $destinationList)),
        'License type' => array('Type' => 'dropdown', 'Options' => 'File Backup,MS SQL Server,MS Exchange,MS SQL Server + MS Exchange,Network (5 shares),Network (20 shares),Bare Metal,Virtual Machine,Virtual Machine Socket,Ultimate,Desktop,Microsoft 365 / Google Workspace,Image Based,Server,No license( trial ),Advanced Rebranding & Custom SSL'),
        'Delete data' => array('Type' => 'yesno','Description' => 'Check to delete the client backup data when an account is terminated'),
    );

    return $configarray;
}

function cloudberry_CreateAccount($params)
{
    try {

        // Old feature DEPRECATED
        $computers = isset($params['configoptions']['Computers'])?$params['configoptions']['Computers']:1;

        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }

        $secured = $ssl?true:false;
        // Check if there's other cloudberry services and assign same service password

        $row = Capsule::table('tblhosting')->where('userid', $params['userid'])->where('domainstatus', 'Active')->get();
        $rewritePassword = count($row)?$row[0]->password:false;
        $licenseType = $params['configoption4'];
        $trial = ($licenseType == 'No license( trial )')?true:false;
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        $serviceId = $params['serviceid'];
        $results = \Whmcsmod\Cloudberry\License::validate($cblicense);
        if ($results != 1) {
            return $results;
        }

        if (!$trial) {
            $licenseObject = new \Cloudberry\Licenses($token,$secured);
            $licensesArray = $licenseObject->getLicenses(1);
            $licenses = array();
            foreach ($licensesArray as $v) {
                if (!$v->IsTaken && ($licenseType == $v->LicenseType) && ($v->DateExpired > date('Y-m-d'))) {
                    $licenses[] = $v;
                }
            }
            if (!count($licenses)) {
                throw new \Exception('No free licenses available for type ' . $licenseType);
            } elseif (count($licenses) < $computers) {
                return "No enough free licenses available for type " . $licenseType;
            }
        }
        if ($whmcsusername) {
            $params['username'] = $params['clientsdetails']['email'];
        } else {
            $params['username'] = $params['customfields']['Backup username'];
        }
        Capsule::table('tblhosting')->where('id', $serviceId)->update(array('username' => $params['username']));


        $request = new \Cloudberry\packages($token,$secured);
        $packages = $request->getPackages();
        foreach ($packages as $v) {
            if ($v->Name == $params['configoption2']) {
                $packageId = $v->ID;
            }
        }
        $request = new \Cloudberry\Destinations($token,$secured);
        $destinations = $request->getDestinations();
        foreach ($destinations as $v) {
            if ($v->Destination == $params['configoption3']) {
                $accountId = $v->AccountID;
            }
        }
        $destination = new stdClass();
        $destination->AccountID = $accountId;
        $destination->Destination = $params['configoption3'];
        $destination->PackageID = $packageId;
        
        $users = new \Cloudberry\Users($token,$secured);
        $user = $users->getUserByEmail($params['username']);
        if (!$user) {
            $udata = new stdClass();
            $udata->ID = (string) $params['serviceid'];
            $udata->Email = $params['username'];
            $udata->FirstName = $params['clientsdetails']['firstname'];
            $udata->LastName = $params['clientsdetails']['lastname'];
            $udata->Company = $params['clientsdetails']['companyname'];
            $udata->Enabled = 'true';
            $udata->Password = $params['password'];
            $udata->DestinationList = array($destination);
            $udata->NotificationEmails = array();
            $udata->SendEmailInstruction = $notifications ? 'true' : 'false';
            $udata->LicenseManagmentMode = 0;
            $uid = $users->createUser($udata);
            $user = $users->getUserById($uid);
            $user->LicenseManagmentMode = 0;
            $users->updateUser($user);
            $destinationId = $user->DestinationList[0]->ID;
        } else {
            $response = $request->addDestination($user->ID, $accountId, $params['configoption3'], $packageId);
            $destinationId = 0;
        }
        if ($user) {
            if( !$user->ID ){
                throw new \Exception("User could not be created");
            }
            $row = Capsule::table('tblcustomfields')->where('fieldname', 'cloudberry user id')->where('relid', $params['pid'])->get();
            Capsule::table('tblcustomfieldsvalues')->where('relid', $params['serviceid'])->where('fieldid', $row[0]->id)->update(array('value' => $user->ID));
            if (!$trial) {
                for ($j=0;$j < $computers; $j++) {
                    $licenseObject->grantLicense($user->ID, $licenses[$j]->ID);
                }
            }
            if ($rewritePassword) {
                Capsule::table('tblhosting')->where('id', $params['serviceid'])->update(['password' => $rewritePassword]);
            }
            if( !$trial ){
                Capsule::table('mod_cloudberry')->insert(['user_id' => $user->ID,'license_id' => $licenses[0]->ID,'service_id' => $params['serviceid'],'destination_id' => $destinationId]);
            }else{
                Capsule::table('mod_cloudberry')->insert(['user_id' => $user->ID,'license_id' => '0','service_id' => $params['serviceid'],'destination_id' => '0']);
            }
            return 'success';
        } else {
            throw new \Exception($uid);
        }
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function cloudberry_TerminateAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $secured = $ssl?true:false;
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        $licenseObject = new \Cloudberry\Licenses($token,$secured);
        $destinationObject = new \Cloudberry\Destinations($token,$secured);
        $licenseType = $params['configoption4'];
        if ($whmcsusername) {
            $params['username'] = $params['clientsdetails']['email'];
        } else {
            $params['username'] = $params['customfields']['Backup username'];
        }
        $users = new \Cloudberry\Users($token,$secured);
        $user = $users->getUserByEmail($params['username']);
        $license = Capsule::table('mod_cloudberry')->where('service_id', $params['serviceid'])->get();
        $licenseObject->releaseLicense($user->ID, $license[0]->license_id);
        $destinationObject->deleteDestinationFromUserById($user->ID, $license[0]->license_id);
        $licenses = $licenseObject->getLicenseByUserId($user->ID);
        $trial = false;
        foreach( $licenses as $license ){
            if( $license->IsTrial ){
                $trial = true;
            }
        }
        $nLicenses = count($licenses);
        if ( !$nLicenses || ( ( $nLicenses == 1 ) && $trial )   ) {
            if( $params['configoption5'] ){
                $response = $users->deleteUser($user->ID);
            }else{
                $response = $users->deleteUser($user->ID,false);
            }
        }
        if (!$response) {
            Capsule::table('mod_cloudberry')->where('service_id', $params['serviceid'])->delete();
            return 'success';
        } else {
            return $response->Message;
        }
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage(), $e->getTraceAsString());

        return $e->getMessage();
    }
}

function cloudberry_SuspendAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $secured = $ssl?true:false;
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        if ($whmcsusername) {
            $params['username'] = $params['clientsdetails']['email'];
        } else {
            $params['username'] = $params['customfields']['Backup username'];
        }
        $users = new \Cloudberry\Users($token,$secured);
        $user = $users->getUserByEmail($params['username']);
        $newUser = new stdClass();
        $newUser->ID = $user->ID;
        $newUser->Enabled = false;
        $response = $users->updateUser($newUser);

        if (!$response) {
            return 'success';
        } else {
            return $response->Message;
        }
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function cloudberry_UnsuspendAccount($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $secured = $ssl?true:false;
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        if ($whmcsusername) {
            $params['username'] = $params['clientsdetails']['email'];
        } else {
            $params['username'] = $params['customfields']['Backup username'];
        }
        $users = new \Cloudberry\Users($token,$secured);
        $user = $users->getUserByEmail($params['username']);
        $newUser = new stdClass();
        $newUser->ID = $user->ID;
        $newUser->Enabled = true;
        $response = $users->updateUser($newUser);
        if (!$response) {
            return 'success';
        } else {
            return $response->Message;
        }
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function cloudberry_ChangePackage($params)
{
    try {
        $computers = isset($params['configoptions']['Computers'])?$params['configoptions']['Computers']:0;
        $licenseType = $params['configoption4'];
        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $secured = $ssl?true:false;
        if ($whmcsusername) {
            $params['username'] = $params['clientsdetails']['email'];
        } else {
            $params['username'] = $params['customfields']['Backup username'];
        }
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        $users = new \Cloudberry\Users($token,$secured);
        $user = $users->getUserByEmail($params['username']);
        $request = new \Cloudberry\packages($token,$secured);
        $packages = $request->getPackages();
        foreach ($packages as $v) {
            if ($v->Name == $params['configoption2']) {
                $packageId = $v->ID;
            }
        }
        $destination = new stdClass();
        $destination->ID = $user->DestinationList[0]->ID;
        $destination->UserId = $user->ID;
        $destination->AccountID = $user->DestinationList[0]->AccountID;
        $destination->Destination = $params['configoption3'];
        $destination->PackageID = (int) $packageId;

        $destinationObject = new \Cloudberry\Destinations($token,$secured);
        $isUpdated = $destinationObject->updateDestination($destination);
        if ($isUpdated) {
            //throw new Exception($isUpdated);
        }
        if ($computers) {
            $licenseObject = new \Cloudberry\Licenses($token,$secured);
            $licensesArray = $licenseObject->getLicenses(1);
            $licenses = [];
            foreach ($licensesArray as $v) {
                if (!$v->IsTaken && ($licenseType == $v->LicenseType) && ($v->DateExpired > date('Y-m-d'))) {
                    $licenses[] = $v;
                }
            }
            $cbuid = $user->ID;
            $ulicenses = $licenseObject->getLicenseByUserId($cbuid);
            if ($computers < count($ulicenses)) { // Downgrade
                $licensesToRemove = count($ulicenses) - $computers;
                for ($c=0;$c < $licensesToRemove;$c++) {
                    foreach ($ulicenses as $l) {
                        if ($l->LicenseType == $licenseType) {
                            $licenseObject->releaseLicense($cbuid, $l->ID);
                            break;
                        }
                    }
                }
            } elseif ($computers > count($ulicenses)) { // Upgrade
                $licensesToAdd = $computers - count($ulicenses);
                for ($c=0; $c < $licensesToAdd; $c++) {
                    foreach ($licenses as $k => $l) {
                        if ($l->LicenseType == $licenseType) {
                            $licenseObject->grantLicense($cbuid, $l->ID);
                            unset($licenses[$k]);
                            break;
                        }
                    }
                }
            }
        }

        return 'success';
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function cloudberry_ChangePassword($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        if ($whmcsusername) {
            $params['username'] = $params['clientsdetails']['email'];
        } else {
            $params['username'] = $params['customfields']['Backup username'];
        }
        $secured = $ssl?true:false;
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        $users = new \Cloudberry\Users($token,$secured);
        $user = $users->getUserByEmail($params['username']);
        $request = new \Cloudberry\Users($token,$secured);
        $user->Password = $params['password'];
        $response = $request->updateUser($user);

        return 'success';
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function cloudberry_ClientArea($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $secured = $ssl?true:false;
        $results = \Whmcsmod\Cloudberry\License::validate($cblicense);
        if ($results != 1) {
            return $results;
        }

        if ($whmcsusername) {
            $params['username'] = $params['clientsdetails']['email'];
        } else {
            $params['username'] = $params['customfields']['Backup username'];
        }
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        $users = new \Cloudberry\Users($token,$secured);
        $user = $users->getUserByEmail($params['username']);
        $diskUsage = round($user->SpaceUsed / 1073741824, 2);
        $licenseObject = new \Cloudberry\Licenses($token,$secured);
        $licensesArray = $licenseObject->getLicenses(1);
        $ulicenses = $licenseObject->getLicenseByUserId($user->ID);
        $buildsObject = new \Cloudberry\Builds($token,$secured);
        $builds = $buildsObject->getBuilds();
        $values = [];
        $values['vars'] = array();
        $values['vars']['username'] = $params['username'];
        $values['vars']['password'] = $params['password'];
        $values['vars']['spaceUsed'] = $diskUsage;
        $values['vars']['licenses'] = $ulicenses;
        $values['vars']['builds'] = $builds;
        $values['vars']['downloads'] = $downloads;
        if ($cbdomain == '') {
            $values['vars']['resellerDomain'] = '#';
        } else {
            $values['vars']['resellerDomain'] = $cbdomain;
        }
        $values['templatefile'] = 'templates/clientarea';
        return $values;
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function cloudberry_UsageUpdate($params)
{
    try {
        $row = Capsule::table('tbladdonmodules')->where('module', 'cloudberry')->get();
        foreach ($row as $setting) {
            ${$setting->setting} = $setting->value;
        }
        $secured = $ssl?true:false;
        $services = Capsule::table('tblhosting')->where('server', intval($params['serverid']))->get();
        $results = \Whmcsmod\Cloudberry\License::validate($cblicense);
        if ($results != 1) {
            return $results;
        }
        $auth = new \Cloudberry\Provider($cbusername, $cbpassword,$secured);
        $request = $auth->getToken();
        $token = $request->access_token;
        $users = new \Cloudberry\Users($token,$secured);
        foreach ($services as $service) {
            $product = Capsule::table('tblproducts')->where('id', $service->packageid)->first();
            $diskLimit = $product->overagesdisklimit;
            if ($whmcsusername) {
                $username = $service->username;
            } else {
                $command = 'GetClientsProducts';
                $postData = [
                        'serviceid' => $service->id,
                        'stats' => true,
                    ];
                $admin = Capsule::table('tbladmins')->first();
                $results = localAPI($command, $postData, $admin->username);
                $configOptions = isset($results['products']['product'][0]['customfields']['customfield'])?$results['products']['product'][0]['customfields']['customfield']:'';
                foreach ($configOptions as $configOption) {
                    if ($configOption['name'] == 'Backup username') {
                        $username = $configOption['value'];
                    }
                }
            }
            $user = $users->getUserByEmail($username);
            if ($user && $user->SpaceUsed) {
                update_query("tblhosting", array("diskusage" => round($user->SpaceUsed / 1024 / 1024), "lastupdate"=>"now()",'disklimit' => $diskLimit), array("id"=> $service->id));
            }
        }
    } catch (Exception $e) {
        logModuleCall('cloudberry', __FUNCTION__, $params, $e->getMessage());

        return $e->getMessage();
    }
}

function cloudberry_AdminLink($params)
{
    return '';
}

function cloudberry_AdminCustomButtonArray()
{
    return [];
}

function cloudberry_ClientAreaCustomButtonArray()
{
    return [];
}
