<?php
use Illuminate\Database\Capsule\Manager as Capsule;

$html .= '
<div class="alert alert-info" style="margin-top:10px;">' . $vars["_lang"]["failover_description"] . '</div>
<div>
    <form method="post" action="?module=onlinenet&action=failover">
        <table class="table table-striped table-bordered table-condensed">
            <tr><th>' . $vars["_lang"]["failover_source"] . '</th><th>' . $vars["_lang"]["failover_destination"] . '</th><th>' . $vars["_lang"]["failover_mac"] . '</th><th>' . $vars["_lang"]["failover_status"] . '</th></tr>';
foreach ($failovers as $failover) { 
    $html .= "<tr><td>{$failover->source}</td><td>
        <form method='POST'>
            <input name='newip' type='text' value='{$failover->destination}'>
            <input type='submit' name='updateip' value='Update' class='btn btn-success' style='margin-left:5px;'>
            <input type='hidden' name='source' value='{$failover->source}'>
            
        </form></td><td>{$failover->mac} <a href='addonmodules.php?module=onlinenet&action=failover&ip={$failover->source}&generatemac=1'  class='btn btn-success' style='margin-left:5px;'>Generate</a></td><td>{$failover->status}</td></tr>";
}
$html .= '
    </table>
</div>
        ';
for ($j = 1; $j <= $totalPages; ++$j) {
    $html .= "<input type='submit' class='btn'  name='page' value=".$j.'>';
}

