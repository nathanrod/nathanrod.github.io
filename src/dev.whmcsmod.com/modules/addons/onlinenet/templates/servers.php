<?php
use Illuminate\Database\Capsule\Manager as Capsule;
$html .= '
<div class="alert alert-info" style="margin-top:10px;">' . $vars["_lang"]["servers_description"] . '</div>
<div>
    <form method="post" action="?module=onlinenet&action=servers">
        <table class="table table-striped table-bordered table-condensed">
            <TR><TH>' . $vars["_lang"]["servers_id"] . '</TH><th>' . $vars["_lang"]["servers_type"] .'</th><TH>' . $vars["_lang"]["servers_hostname"] .'</TH><TH>' . $vars["_lang"]["servers_address"] .'</TH><th>' . $vars["_lang"]["servers_location"] .'</th><th>' . $vars["_lang"]["servers_status"] .'</th><TH>' . $vars["_lang"]["servers_assigned"] .'</TH></TR>
    ';
$j = ++$page * $rowsPerPage;
foreach ($servers as $server) { 
    $userId = '';
    $row = Capsule::table('tblservers')->where('accesshash', $server->id)->first();
    if( $row ){
        $service = Capsule::table('tblhosting')->join('tblclients','tblclients.id','=','tblhosting.userid')->where('server', $row->id)->select('tblhosting.*')->first();
        if( $service ){
            $userId = $service->userid;
        }
    }
    if (!$j) {
        break;
    }
    $html .= "<tr><td>{$server->id}</td><td>{$server->offer}</td><td>{$server->hostname}</td><td>{$server->network->ip[0]}</td><td>{$server->location->datacenter}</td><td>" . $service->domainstatus . "</td><td><a href='clientsservices.php?userid={$userId}&id={$service->id}'>{$userId}</a></td>";
    //$html .= '<input type="radio" CHECKED name="serverId" value='.$server->id.'></td></tr>';
    $html .= '</tr>';
    --$j;
}
$html .= '
    </TABLE>
    <div class="btn-group">
        ';
            for ($j = 1; $j <= $totalPages; ++$j) {
                $html .= "<input type='submit' class='btn'  name='page' value=".$j.'>';
            }

            $html .='
        </div>
        <br>
        <input type="hidden" name="regionSufix" value="' .$region.'">
        <!--<input type="submit"  name="action" value="Manage" class="btn btn-success">-->
 <!--       <input type="submit"  name="action" value="Details" class="btn btn-info">  -->
        </form>
</div>
        ';
