<div id="rescue">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rescue">Rescue</a>
        </li>
    </ol>
    <table class="table  table-bordered table-condensed">
        <tr><th>Status: </th><td>{$server->power}</td></tr>
        <tr><th>Mode: </th><td>{$server->boot_mode}</td></tr>
        {if $server->rescue_credentials }
            <tr><th>Login: </th><td>{$server->rescue_credentials->login}</td></tr>
            <tr><th>password: </th><td>{$server->rescue_credentials->password}</td></tr>
            <tr><th>Protocol: </th><td>{$server->rescue_credentials->protocol}</td></tr>
            <tr><th>Ip: </th><td>{$server->rescue_credentials->ip}</td></tr>
        {/if}
    </table>
    <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="id" value="{$serviceid}" />
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="rescue" />
        <select name="rescueOs" style="float:left;">
            {foreach from=$rescueImages item=image}
                <option value="{$image}">{$image}</option>
            {/foreach}
        </select>
        <input type="submit" VALUE="Rescue" class="btn btn-warning" style="float:left;">
    </form>
    <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="id" value="{$serviceid}" />
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="unrescue" />
        <input type="submit" value="Disable rescue" class="btn btn-danger" style="float:left;margin-left:10px;">
    </form>
</div>

