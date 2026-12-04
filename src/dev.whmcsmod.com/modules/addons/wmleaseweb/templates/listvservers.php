<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


$html .= "
<ol class='breadcrumb'>
    <li><a href='addonmodules.php?module=wmleaseweb'>Home</a></li>
    <li class='active'>Virtual servers</li>
</ol>

";


$client = new \Leaseweb\VirtualServer( $apiKey);
$servers = $client->getServers();
if( isset( $servers->errorCode ) ){
    $html .= '<H1>' . $servers->errorMessage . '</H1>';
}
//            var_dump($servers);die();
$serverList = array();
foreach ($servers->virtualServers as $server) {
            $serverList[] = array(
                    'packId' => $server->id,
                    'name' => $server->serverName,
                    'ipv4' => $server->ipAddresses[0]->ip,
                    'template' => $server->template,
                    'status' => $server->status
                );
             }

             $totalPages = ceil(count($serverList) / $rowsPerPage);

            $page--;
            if($totalPages > 1)
                $serverList = array_slice($serverList, ($page * $rowsPerPage), $rowsPerPage);

            if($serverList)
        {

 $html .= '
        <form method="post" action="?module=wmleaseweb">
    <TABLE class="table table-striped table-bordered table-condensed">
    <TR><TH>Id</TH><TH>Name</TH><th>Ip address</th><TH>Assigned to</TH></TR>
    ';
            $j = ++$page * $rowsPerPage;


            foreach ($serverList as $server) {
                if (!$j)
                    break;
                $html.= '<tr><td>' . $server['packId'] . '</td><td>' . $server['name'] . '</td>';
                $sql = "SELECT * FROM tblservers WHERE accesshash='" . $server['packId'] .  "'";
                $row = mysql_fetch_object( full_query( $sql ) );
                if( $row ){
                    $sql = "SELECT * FROM tblhosting WHERE server='" . $row->id .  "'";
                    $row = mysql_fetch_object( full_query( $sql ) );
                }
                $html .= '<td>' .  $server['ipv4']. '</td>';
                if( $row )
                    $html .= '<td><a href="clientssummary.php?userid=' . $row->userid . '">' . $row->userid . '</a></td>';
                else
                    $html .= '<td></td>';
                $html .= '<td><input type="radio" CHECKED name="serverId" value=' . $server['packId'] . '></td></tr>';
                $j--;
            }

            $html .= '
    </TABLE>

 <div class="btn-group">
        ';
            for ($j = 1; $j <= $totalPages; $j++) {

                $html .= "<input type='submit' class='btn'  name='page' value=" . $j . ">";
            }

            $html .= '
        </div>
        <br>
        <input type="hidden" name="action" value="list-vservers">
        <input type="hidden" name="regionSufix" value="' . $region . '">
        <input type="hidden" name="list-vservers" value="1">
        <input type="submit"  name="action" value="Details" class="btn btn-info">
        </form>
        ';
        }

