<?php
use Illuminate\Database\Capsule\Manager as Capsule;

if($success){
    $html .='<div class="alert alert-success">Abuse report replied successfully</div>';
}


$html .= '
<div class="alert alert-info" style="margin-top:10px;">' . $vars["_lang"]["abuse_description"] . '</div>
<div>
        <table class="table table-striped table-bordered table-condensed">
            <tr><th>ID</th><th>Date</th><th>Type</th><th>Service</th><th>Sender</th><th>Description</th><th>Status</th><th>Action</th></TR>
    ';
$j = ++$page * $rowsPerPage;
foreach ($abuses as $abuse) { 
    if (!$j) {
        break;
    }
    $html .= "<tr><td>{$abuse->id}</td><td>{$abuse->date}</td><td>{$abuse->type}</td><td>{$abuse->service}</td><td>{$abuse->sender}</td><td>{$abuse->description}</td><td>{$abuse->status}</td>";
    if( $abuse->status == 'Pending' ){
        $html .= "<td>
            <form action='addonmodules.php?module=onlinenet&action=abusereply' method='POST'>
                <input type='submit' name='reply' value='Reply' class='btn btn-info'>
                <input type='hidden' name='abuseId' value='" . $abuse->id . "'>
            </form></td>
        ";
    }else{
        $html .= "<td></td>";
    }
    $html .= '</tr>';
    --$j;
}
$html .= '
    </table>
</div>
        ';
for ($j = 1; $j <= $totalPages; ++$j) {
    $html .= "<input type='submit' class='btn'  name='page' value=".$j.'>';
}

