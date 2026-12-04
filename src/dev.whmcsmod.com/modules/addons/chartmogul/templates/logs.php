<?php
$html .= "
<link rel='stylesheet' type='text/css'  href='../modules/addons/chartmogul/assets/css/datatables.min.css' />
<script src='../modules/addons/chartmogul/assets/js/datatables.min.js'></script>
<script>
$(document).ready(function() {
    $('#datatable').DataTable({
       'responsive': true,
       'bSort' : false,
       'bInfo' : false
    });
 } );


</script>
</br>
<div class='alert alert-info' role='alert'>{$vars['_lang']['logs_desc']}</div>
";
if( $logs ){
    $html .= "
    <div>
        <table id='datatable' cellspacing='0' width='100%'>
        <thead>
        <tr><th>Date</th><th>message</th></tr>
        </thead>
        <tbody>
    ";

    foreach( $logs as $log){
        $data = strip_tags( unserialize( $log->data ) );
        $html .= "<tr><td>{$log->created_at}</td><td>{$data}</td></tr>";
    }

    $html .="
        </tbody>
        </table>
    </div>
    <a class='btn btn-danger' href='?module=chartmogul&action=logs&clear=1'>{$vars['_lang']['logs_clear']}</a>
";
}else{
    $html .= "<div class='alert alert-success' role='alert'>{$vars['_lang']['logs_empty']}</div>";
}

