<div class="tab-pane" id="network">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="breadcrumb-item active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=ipmi">{$lang.breadcrumb.ipmi}</a>
        </li>
    </ol>
    <div>

<div>
<div class="alert alert-info">{$lang.ipmi.description}</div>
{if $ipmiDetails->response->credentials->status eq 'ACTIVE'}
<table class="table table-bordered table-condensed">
    <tr><td>{$lang.ipmi.status}</td><td>{$ipmiDetails->response->credentials->status}</td></tr>
    <tr><td>{$lang.ipmi.url}</td><td>{$ipmiDetails->response->credentials->url}</td></tr>
    <tr><td>{$lang.ipmi.login}</td><td>{$ipmiDetails->response->credentials->login}</td></tr>
    <tr><td>{$lang.ipmi.password}</td><td>{$ipmiDetails->response->credentials->password}</td></tr>
    <tr><td>{$lang.ipmi.expiration}</td><td>{$ipmiDetails->response->credentials->expiration}</td></tr>
</table>
{/if}
</div>
<form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&ma=ipmi" method="post">
    <input type="hidden" name="id" value="{$serviceid}"/>
    <input type="hidden" name="modop" value="custom" />
    <input type="hidden" name="ma" value="ipmi" />
    {if $ipmiDetails->response->credentials->status eq 'ACTIVE'}
        <button class="btn btn-danger" type="submit" name="delete-ipmi">Delete IPMI session</button>
    {else}
        <div class="form-group">
            <label for="settings-hostname">{$lang.ipmi.ip}</label>
            <input type="text" id="settings-hostname" placeholder="Ip address to grant IPMI access" class="form-control" name="ipv4" required>
        </div>
        <button class="btn btn-success" type="submit" name="create-ipmi">Create IPMI session</button>
    {/if}
</form>
</div>
