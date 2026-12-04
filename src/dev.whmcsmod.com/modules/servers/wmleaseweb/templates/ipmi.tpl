<div class="tab-pane" id="network">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=ipmi">{$lang.breadcrumb.ipmi}</a>
        </li>
    </ol>
    <div>

<div>
<div class="alert alert-info">{$lang.ipmi.description}</div>
<table class="table table-bordered table-condensed">
    <tr><td>{$lang.ipmi.ip}</td><td>{$server->networkInterfaces->remoteManagement->ip}</td></tr>
    <tr><td>{$lang.ipmi.gateway}</th><td>{$server->networkInterfaces->remoteManagement->gateway}</td></tr>
</table>
</div>
</div>
