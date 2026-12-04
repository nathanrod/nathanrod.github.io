<?php

use Illuminate\Database\Capsule\Manager as Capsule;


$html .= "<div class='alert alert-info' role='alert'>{$vars['_lang']['manage_servers_description']}</div>";

    $serverList = [];
    foreach ($servers->response->servers as $server) {
        $serverList[] = $server;
    }
    
    if ($serverList) {
        $html .= '
            <form>
                <input type="hidden" name="module" value="oneprovider">
                <input type="hidden" name="action" value="serverinfo">
                <table class="table table-striped table-bordered table-condensed">
                    <tr><th>Id</th><th>Hostname</th><th>Ip</th><th>Location</th><th>Status</th><th>Assigned to</th><th></th></tr>
        ';
        foreach ($serverList as $server) {
            $html .= '<tr><td>'.$server->server_id.'</td><td>'.$server->hostname.'</td><td>' . $server->ip_addr . '</td><td>' . $server->location . '</td><td>' . $server->status . '</td>';
            $row = Capsule::table('tblservers')->where('accesshash', $server->server_id)->first();
            if ($row) {
                $row = Capsule::table('tblhosting')->where('server', $row->id)->first();
            }
            if ($row) {
                $html .= '<td><a href="clientssummary.php?userid='.$row->userid.'">'.$row->userid.'</a></td>';
            } else {
                $html .= '<td></td>';
            }
            $html .= '<td><input type="radio" CHECKED name="serverId" value='.$server->server_id.'></td></tr>';
        }
        $html .= '
        </table>
        <br>
        <input type="submit"  value="Details" class="btn btn-info" style="margin-top:10px;">
        </form>
        ';
    }
