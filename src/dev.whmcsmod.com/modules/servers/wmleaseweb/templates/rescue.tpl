<div class="tab-pane" id="rescue">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rescue">{$lang.breadcrumb.rescue_mode}</a>
        </li>
    </ol>
    <div class="alert alert-info"><i class="fa fa-info-circle fa-lg"></i> {$lang.rescue.description}</div>
    <table class="table  table-bordered table-condensed">
        <tr><th>{$lang.rescue.rescue_username}: </th><td>{$credentials->username}</td></tr>
        <tr><th>{$lang.rescue.rescue_password}: </th><td>{$credentials->password}</td></tr>
    </table>
    <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="id" value="{$serviceid}" />
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="rescue" />
        <div class="form-group">
            <label class="control-label">{$lang.rescue.rescue_image}</label></br>
            <select name="rescueOs">
                {foreach from=$rescueImages item=image}
                    <option value="{$image->id}">{$image->name}</option>
                {/foreach}
            </select>
        </div>
        <div class="form-group">
            <label class="control-label">{$lang.rescue.ssh_keys}</label>
            <textarea name="ssh-keys" class="bmp-form-field form-control"></textarea>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-default">{$lang.rescue.launch}</button>
        </div>
    </form>
</div>

