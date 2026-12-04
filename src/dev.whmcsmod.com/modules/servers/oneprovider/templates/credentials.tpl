
<div>
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active breadcrumb-item">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionCredentials">{$lang.breadcrumb.credentials}</a>
        </li>
    </ol>

    <div class="alert alert-info">{$lang.credentials.description}</div>
    <table class="table  table-bordered table-condensed">
            <tr><th>{$lang.credentials.username}: </th><td>{$serverInfo->response->username}</td></tr>
            <tr><th>{$lang.credentials.password}: </th><td>{$serverInfo->response->root_password}</td></tr>
            <tr><th>{$lang.rescue.protocol}: </th><td>ssh</td></tr>
            <tr><th>{$lang.rdns.ip}: </th><td>{$serverInfo->response->ip_addr}</td></tr>
        {if $serverDetails->server_info->boot_mode eq 'rescue'}
            <tr><th>{$lang.rescue.rescue_username}: </th><td>{$serverDetails->server_info->rescue_credentials->login}</td></tr>
            <tr><th>{$lang.rescue.rescue_password}: </th><td>{$serverDetails->server_info->rescue_credentials->password}</td></tr>
            <tr><th>{$lang.rescue.protocol}: </th><td>{$serverDetails->server_info->rescue_credentials->protocol}</td></tr>
            <tr><th>{$lang.rescue.ip}: </th><td>{$serverDetails->server_info->rescue_credentials->ip}</td></tr>
        {/if}
    </table>
</div>
