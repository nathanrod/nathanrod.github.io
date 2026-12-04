
<div>
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=credentials">{$lang.breadcrumb.credentials}</a>
        </li>
    </ol>

    <div class="alert alert-info">{$lang.credentials.description}</div>
    <table class="table">
        <tr><th>{$lang.credentials.type}</th><th>{$lang.credentials.username}</th><th>{$lang.credentials.password}</th></tr>
        {foreach from=$credentials item=credential}
            <tr><td>{$credential->type}</td><td>{$credential->username}</td><td>{$credential->password}</td></tr>
        {/foreach}
    </table>
</div>
