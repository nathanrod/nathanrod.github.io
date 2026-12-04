<?php

use Illuminate\Database\Capsule\Manager as Capsule;

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

$html .= "<div class='alert alert-info' role='alert'>{$vars['_lang']['manage_servers_description']}</div>";

    $serverList = [];
    foreach ($servers["vps"] as $server) {
        $ip = reset($server["ips"]);
        $serverList[] = [
            'ID' => $server["id"],
            'Type' => $server["pack"],
            'IP' => $ip["ip"],
        ];
    }
    $totalPages = ceil( count($servers["vps"]) / $rowsPerPage);
    --$page;
    if ($serverList) {
        $html .= '
            <form>
                <input type="hidden" name="module" value="leasewebvps">
                <input type="hidden" name="action" value="servers">
                <input type="hidden" name="region" value="' . $_GET["region"] . '">
                <table class="table table-striped table-bordered table-condensed">
                    <tr><th>Id</th><th>Name</th><th>IP</th><th>Assigned to</th></tr>
        ';
        $j = ++$page * $rowsPerPage;
        foreach ($serverList as $server) {
            if (!$j) {
                break;
            }
            $html .= '<tr><td>'.$server['ID'].'</td><td>'.$server['Type'].'</td><td>' . $server["IP"] .  '</td>';
            $row = Capsule::table('tblservers')->where('accesshash', $server['ID'])->first();
            if ($row) {
                $row = Capsule::table('tblhosting')->where('server', $row->id)->first();
            }
            if ($row) {
                $html .= '<td><a href="clientssummary.php?userid='.$row->userid.'">'.$row->userid.'</a></td>';
            } else {
                $html .= '<td></td>';
            }
            $html .= '<td><input type="radio" CHECKED name="serverId" value='.$server['ID'].'></td></tr>';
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
