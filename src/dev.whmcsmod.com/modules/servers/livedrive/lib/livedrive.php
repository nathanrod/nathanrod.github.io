<?php


if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

if (!class_exists('nusoap_base'))
    require_once("nusoap/nusoap.php");

use Illuminate\Database\Capsule\Manager as Capsule;

class livedrive {

    private $url = "https://resellersportal.livedrive.com/ResellersServiceV2/ResellerAPI.asmx?WSDL";
    private $client;
    public $apikey;
    private $ccv;
    private $resellerEmail;

    public function __construct() {
        $this->client = new nusoap_client($this->url, 'wsdl');
        $row = Capsule::table('tbladdonmodules')->where('module','livedrive')->where('setting','ldkey')->first();
        $this->apikey = $row->value;
        $row = Capsule::table('tbladdonmodules')->where('module','livedrive')->where('setting','ldccv')->first();
        $this->ccv = $row->value;
        $row = Capsule::table('tbladdonmodules')->where('module','livedrive')->where('setting','ldemail')->first();
        $this->resellerEmail = $row->value;
    }

    public function addUserAccount($params) {

        /* @return account id

         */

        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "email" => $params['username'],
            "password" => $params['password'],
            "confirmPassword" => $params['password'],
            "subdomain" => $params['customfields']['subdomain'],
            "isSharing" => $params['configoption4'],
            "hasWebApps" => $params['configoption5'],
            "firstName" => $params['clientsdetails']['firstname'],
            "lastName" => $params['clientsdetails']['lastname'],
            "ProductType" => $params['configoption1']
        );

        switch ($params["configoption1"]) {
            case "Backup":
                $parameters["BackupCapacity"] = $params["configoption2"];
                break;

            case "Briefcase":
                $parameters["BriefcaseCapacity"] = $params["configoption3"];
                break;

            case "BackupAndBriefCase":
                $parameters["BriefcaseCapacity"] = $params["configoption3"];
                $parameters["BackupCapacity"] = $params["configoption2"];
                break;
        }



        $response = $this->client->call("AddUserWithLimit", $parameters);

        $result = array();

        if ($response['AddUserWithLimitResult']['ID'] != 0) {
            $result["value"] = $response['AddUserWithLimitResult']['ID'];
        } else {
            $result["error"] = $response['AddUserWithLimitResult']['Header']['Description'];
        }

        return $result;
    }

    public function addBusinessAccount($params) {

        /* @return account id

         */
        $businessUsers = ( isset( $params["configoptions"]["Business users"] ) )?$params["configoptions"]["Business users"]:$params["configoption6"];

        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "email" => $params['username'],
            "password" => $params['password'],
            "confirmPassword" => $params['password'],
            "subdomain" => $params['customfields']['subdomain'],
            "firstName" => $params['clientsdetails']['firstname'],
            "lastName" => $params['clientsdetails']['lastname'],
            "ProductType" => $params['configoption1'],
            "companyName" => $params['clientsdetails']['companyname'],
            "BusinessUserCapacity" =>  $businessUsers,
            "BusinessSpaceCapacity" => $params['configoption7']
        );


        $response = $this->client->call("AddBusinessUser", $parameters);



        $result = array();

        if ($response['AddBusinessUserResult']['ID'] != 0) {
            $result["value"] = $response['AddBusinessUserResult']['ID'];
        } else {
            $result["error"] = $response['AddBusinessUserResult']['Header']['Description'];
        }

        return $result;
    }

    public function getAccount($sid) {
        if ($sid == "")
            return 0;
        $row = Capsule::table('mod_livedrive')->where('id_service',$sid)->first();
        if( $row ){
            return $row->id_liveserver;
        }else{
            return 0;
        }
    }

    public function terminateAccount($params) {

        /* return Closed user id
         */

        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $params['userId'],
        );


        $response = $this->client->call("CloseUser", $parameters);

        return $response['CloseUserResult']['ID'];
    }

    public function suspendAccount($params) {


        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $params['userId'],
            "suspended" => true,
        );


        $response = $this->client->call("SuspendUser", $parameters);

        if ($response['SuspendUserResult']['Header']['Code'] != 'SuspendError') {
            $result["value"] = $response['SuspendUserResult']['ID'];
        } else {
            $result["error"] = $response['SuspendUserResult']['Header']['Description'];
        }

        return $result;
    }

    public function unsuspendAccount($params) {

        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $params['userId'],
            "suspended" => false,
        );


        $response = $this->client->call("SuspendUser", $parameters);

        if ($response['SuspendUserResult']['Header']['Code'] != 'SuspendError') {
            $result["value"] = $response['SuspendUserResult']['ID'];
        } else {
            $result["error"] = $response['SuspendUserResult']['Header']['Description'];
        }

        return $result;
    }

    public function changeAccountPassword($params) {


        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $params['userId'],
            "email" => $params['username'],
            "password" => $params['password'],
            "confirmPassword" => $params['password'],
            "subdomain" => $params['customfields']['subdomain'],
            "isSharing" => $params['configoption3'],
            "hasWebApps" => $params['configoption4'],
            "firstName" => $params['clientsdetails']['firstname'],
            "lastName" => $params['clientsdetails']['lastname']
        );


        $response = $this->client->call("UpdateUser", $parameters);


        if ($response['UpdateUserResult']['ID'] != 0) {
            $result["value"] = $response['UpdateUserResult']['ID'];
        } else {
            $result["error"] = $response['UpdateUserResult']['Header']['Description'];
        }

        return $result;
    }

    public function upgradeAccount($params) {


        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $params['userId'],
            "BriefcaseCapacity" => $params['configoption3']
        );

        $response = $this->client->call("UpgradeUser", $parameters);


        if ($response['UpgradeUserResult']['UserID'] != 0) {
            $result["value"] = $response['UpgradeUserResult']['UserID'];
        } else {
            $result["error"] = $response['UpgradeUserResult']['Header']['Description'];
        }

        return $result;
    }

    public function checkSubdomain($params) {
        if(!isset($_SESSION['Language']))
            $lang = 'english';
        else
            $lang = $_SESSION['Language'];
        
        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "subdomain" => $params['customfields']['subdomain'],
        );


        $response = $this->client->call("SubdomainValid", $parameters);


        switch ($response['SubdomainValidResult']) {
            case "Valid":
                return 1;
                break;

            default:
                return $this->id2Translate($response['SubdomainValidResult'], $lang);
                break;
        }
    }

    function get_random_string($length = 8) {
        $valid_chars = "abcdefghijklmnopqrstuvwxyz";
        // start with an empty random string
        $random_string = "";

        // count the number of chars in the valid chars string so we know how many choices we have
        $num_valid_chars = strlen($valid_chars);

        // repeat the steps until we've created a string of the right length
        for ($i = 0; $i < $length; $i++) {
            // pick a random number from 1 up to the number of valid chars
            $random_pick = mt_rand(1, $num_valid_chars);

            // take the random character out of the string of valid chars
            // subtract 1 from $random_pick because strings are indexed starting at 0, and we started picking at 1
            $random_char = $valid_chars[$random_pick - 1];

            // add the randomly-chosen char onto the end of our string so far
            $random_string .= $random_char;
        }

        // return our finished random string
        return $random_string;
    }

    public function getUsers($page = 1) {

        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "page" => $page,
        );


        $response = $this->client->call("GetUsers", $parameters);
        $totalPages = $response['GetUsersResult']['TotalPages'];
        $users = $response['GetUsersResult']['Collection']['LivedriveUserManagement'];
        if(!$users[0])
        {
            $users = array($users);
        }


        return array(
            "users" => $users,
            "pages" => $totalPages,
        );
    }

      public function getBusinessUsers($page = 1) {

        $parameters = array(
            "apiKey" => $this->apikey,
            "page" => $page,
            "resellerEmail" => $this->resellerEmail,
        );


        $response = $this->client->call("GetBusinessUsers", $parameters);

        $totalPages = $response['GetBusinessUsersResult']['TotalPages'];
        if( isset( $response['GetBusinessUsersResult']['Header']['Code']) &&  $response['GetBusinessUsersResult']['Header']['Code'] == 'UsersError'){
            $users = [];
        }else{
            $users = $response['GetBusinessUsersResult']['Collection']['LivedriveBusinessUserManagement'];
            if(!$users[0]){
                $users = array($users);
            }
        }
        
        return array(
            "users" => $users,
            "pages" => $totalPages,
        );
    }
    
    public function getUser($userId) {

        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $userId,
        );


        $response = $this->client->call("GetUser", $parameters);
        $backupCapacity = $response['GetUserResult']['BackupCapacity'];
        $backupSpaceUsed = $response['GetUserResult']['BackupSpaceUsed'];
        $briefcaseCapacity = $response['GetUserResult']['BriefcaseCapacity'];
        $briefcaseSpaceUsed = $response['GetUserResult']['BriefcaseSpaceUsed'];
        $accountType = $response['GetUserResult']['DisplayType'];

        $user = array(
            "type" => $accountType,
            "backupCapacity" => $backupCapacity,
            "backupSpaceUsed" => $backupSpaceUsed,
            "briefcaseCapacity" => $briefcaseCapacity,
            "briefcaseSpaceUsed" => $briefcaseSpaceUsed,
        );


        return $user;
    }
    
    
    public function getBusinessUser($userId) {

        $response = $this->getBusinessUsers();
        $pages = $response['pages'];
        $currentPage=1;
        
        while($currentPage<=$pages)
        {
            $response = $this->getBusinessUsers($currentPage);
            foreach($response['users'] as $user)
            {
                if($user['ID']==$userId)
                {
                     $user = array(
                        "type" => 'Business',
                        "spaceUsed" => $user['AllocatedSpace'],
                        "users" => $user['AllocatedUsers'],
                        "totalSpace" => $user['TotalSpace'],
                        "totalUsers" => $user['TotalUsers'],
                    );
                     
                    return $user;

                }
                    
            }
            $currentPage++;
        }
        
     
        return false;
        
    }
    

    public function addNasClients($userId, $nclients) {
        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $userId,
            "NasCount" => $nclients,
        );

        $response = $this->client->call("AddNasDevice", $parameters);


        $result = array();

        if ($response['AddNasDeviceResult']['userID'] != 0) {
            $result["value"] = $response['AddNasDeviceResult']['userID'];
        } else {
            $result["error"] = $response['AddNasDeviceResult']['Header']['Description'];
        }

        return $result;
    }

    public function setComputerLimit($userId, $limit = 0) {


        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $userId,
            "clientLimit" => $limit,
        );


        $response = $this->client->call("UpdateUserClientLimit", $parameters);

        if ($response['UpdateUserClientLimit']['userID'] != 0) {
            $result["value"] = $response['UpdateUserClientLimit']['userId'];
        } else {
            $result["error"] = $response['UpdateUserClientLimit']['Header']['Description'];
        }

        return $result;
    }

    public function addBackup($params) {

        /* @return account id

         */
        $parameters = array(
            "apiKey" => $this->apikey,
            "resellerEmail" => $this->resellerEmail,
            "userID" => $params['userId'],
            "BackupCapacity" => $params['configoption7']
        );

        $response = $this->client->call("AddBackupWithLimit", $parameters);

        $result = array();

        if ($response['AddBackupWithLimit']['ID'] != 0) {
            $result["value"] = $response['AddBackupWithLimit']['ID'];
        } else {
            $result["error"] = $response['AddBackupWithLimit']['Header']['Description'];
        }

        return $result;
    }

    public function id2Translate($id,$lang){
        $translations = "modules/servers/livedrive/lang/order.xml";
        $xml = simplexml_load_file ($translations);
        foreach($xml->translation as $v){
            if($id == $v['id'])
                return $v->$lang;
        }
    }
}

