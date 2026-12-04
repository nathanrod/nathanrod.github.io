<?php

use Illuminate\Database\Capsule\Manager as Capsule;

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"



$html .= "<div class='alert alert-info' role='alert'>{$vars['_lang']['manage_servers_description']} (" . strtoupper( $_GET['region']) . ")</div>";

    $serverList = [];
    foreach ($servers->servers as $server) {
        $serverList[] = [
            'packId' => $server->id,
            'name' => $server->contract->internalReference,
            'type' => $server->networkInterfaces->public->ip,
        ];
    }
    //$totalPages = ceil(count($serverList) / $rowsPerPage);
    $totalPages = ceil($servers->_metadata->totalCount / $rowsPerPage);
    --$page;
    /*
    if ($totalPages > 1) {
        $serverList = array_slice($serverList, ($page * $rowsPerPage), $rowsPerPage);
    }
    */
    if ($serverList) {
        $html .= '
            <form>
                <input type="hidden" name="module" value="wmleaseweb">
                <input type="hidden" name="action" value="servers">
                <input type="hidden" name="region" value="' .$_GET['region'].'">
                <table class="table table-striped table-bordered table-condensed">
                    <tr><th>Id</th><th>Name</th><th>Assigned to</th></tr>
        ';
        $j = ++$page * $rowsPerPage;
        foreach ($serverList as $server) {
            if (!$j) {
                break;
            }
            $html .= '<tr><td>'.$server['packId'].'</td><td>'.$server['name'].'</td>';
            $row = Capsule::table('tblservers')->where('accesshash', $server['packId'])->first();
            if ($row) {
                $row = Capsule::table('tblhosting')->where('server', $row->id)->first();
            }
            if ($row) {
                $html .= '<td><a href="clientssummary.php?userid='.$row->userid.'">'.$row->userid.'</a></td>';
            } else {
                $html .= '<td></td>';
            }
            $html .= '<td><input type="radio" CHECKED name="serverId" value='.$server['packId'].'></td></tr>';
            --$j;
        }
        $html .= '
        </table>
        <ul class="pagination">
        ';
        for ($j = 1; $j <= $totalPages; ++$j) {
            $html .= "<li><input type='submit'  name='page' value=".$j.'></li>';
        }
        $html .= '
        </ul>
        <br>
        <input type="submit"  value="Details" class="btn btn-info" style="margin-top:10px;">
        </form>
        ';
    }
