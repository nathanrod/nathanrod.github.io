<div id="backup">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=backup">Backup</a>
        </li>
    </ol>
    <form action="clientarea.php?action=productdetails" method="post">
        <table class="table  table-bordered table-condensed">
            <tr><td>Login:</td><td>{$info->login}</td></tr>
            <tr><td>Server:</td><td>{$info->server}</td></tr>
            <tr><td>Password:</td><td><input type="text" name="backup_password" value="TYPE YOUR NEW PASSWORD"> </td></tr>
            <tr><td>Active:</td><td>{$info->active}</td></tr>
            {if $info->acl_enabled}
                {assign var=acl value='CHECKED'}
            {/if}
            <tr><td>ACL enabled:</td><td><input type="checkbox" name="backup_aclenabled" {$acl}></td></tr>
            {if $info->autologin}
                {assign var=autologin value='CHECKED'}
            {/if}
            <tr><td>Auto login:</td><td><input type="checkbox" name="backup_autologin" {$autologin}></td></tr>
            <tr><td>Quota space:</td><td>{$backup_info->quota_space}</td></tr>
            <tr><td>Quota space used:</td><td>{$info->quota_space_used}</td></tr>
            <tr><td>Quota files:</td><td>{$info->quota_files}</td></tr>
            <tr><td>Quota files used:</td><td>{$info->quota_files_used}</td></tr>
        </table>
        <input type="hidden" name="id" value="{$serviceid}" />
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="editBackup" />
        <input type="submit" value="Update settings" class="btn btn-danger" style="float:left;margin-left:10px;">
    </form>
</div>

