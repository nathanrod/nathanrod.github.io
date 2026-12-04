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
    <li class='active'>Dedicated servers</li>
</ol>

";

$region = $_POST['regionSufix'];
            $client = new Leaseweb($region);
            $status = $client->getInstallStatus($_POST['serverId']);
            $server = $client->getServer($_POST['serverId']);

            $html .= '
                        <TABLE class="table table-striped table-bordered table-condensed" style="width:500px;">
                        <TR><TH>Pack id: </TH><TD>' . $server->server_pack_id . '</TD></TR>
                        <TR><TH>Name: </TH><TD>' . $server->server_name . '</TD></TR>
                        <TR><TH>Interfaces: </TH><TD><ul>
                        ';
            foreach ($server->ip_record as $ip) {
                $html .='
                        <li>' . $ip->ip . '</li>';
            }
            $html .= '</ul></td></tr>
                        <TR><TH>Status: </TH><TD>' . $status->description . '</TD></TR>
                        </TABLE>
                        <input type="submit"  name="action" value="Reboot" class="btn btn-warning">
                        <input type="submit"  name="action" value="Edit rDNS" class="btn btn-success">
                        <input type="submit"  name="action" value="Rescue" class="btn btn-success">
                        <input type="submit"  name="action" value="Reinstall" class="btn btn-danger">
                ';

