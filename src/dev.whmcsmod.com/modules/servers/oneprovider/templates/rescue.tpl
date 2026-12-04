<div class="tab-pane" id="rescue">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active breadcrumb-item">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=actionRescue">{$lang.breadcrumb.rescue_mode}</a>
        </li>
    </ol>
    <div class="alert alert-info"><i class="fa fa-info-circle fa-lg"></i> {$lang.rescue.description}</div>
    <table class="table  table-bordered table-condensed">
        <tr><th>{$lang.dashboard.boot_mode}</th><td>{$serverDetails->server_info->boot_mode}</td></tr>
        {if $serverDetails->server_info->boot_mode eq 'rescue'}
            <tr><th>{$lang.rescue.rescue_username}: </th><td>{$serverDetails->server_info->rescue_credentials->login}</td></tr>
            <tr><th>{$lang.rescue.rescue_password}: </th><td>{$serverDetails->server_info->rescue_credentials->password}</td></tr>
            <tr><th>{$lang.rescue.protocol}: </th><td>{$serverDetails->server_info->rescue_credentials->protocol}</td></tr>
            <tr><th>{$lang.rescue.ip}: </th><td>{$serverDetails->server_info->rescue_credentials->ip}</td></tr>
        {/if}
    </table>
    <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="id" value="{$serviceid}" />
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="rescue" />
        <div class="form-group">
            <label class="control-label">{$lang.rescue.rescue_image}</label></br>
            <select name="rescueOs">
                {foreach from=$serverDetails->rescue_images item=image}
                    <option value="{$image}">{$image}</option>
                {/foreach}
                {foreach from=$serverDetails->rescue_images_2 item=image}
                    <option value="{$image->bootId}">{$image->description}</option>
                {/foreach}
            </select>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-danger">{$lang.rescue.launch}</button>
            {if $serverDetails->server_info->boot_mode eq 'rescue'}
                <button type="submit" class="btn btn-success" name="cancel_rescue">{$lang.rescue.cancel_rescue}</button>
            {/if}
        </div>
    </form>
</div>

