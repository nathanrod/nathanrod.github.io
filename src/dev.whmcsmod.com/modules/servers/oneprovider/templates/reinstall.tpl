<script type='text/javascript' src='modules/servers/wmleaseweb/js/app.js'></script>
<div class="tab-pane" id="reinstall">
    <ol class="breadcrumb">
        <li class="breadcrumb-item">
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active breadcrumb-item">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall">{$lang.breadcrumb.reinstall}</a>
        </li>
    </ol>
    <div class="alert alert-danger">{$lang.reinstall.description}</div>
    <form action="clientarea.php?action=productdetails" method="post">
        <div role="tabpanel" id="settings" class="active tab-pane">
            <div class="form-group">
                <label for="settings-hostname">{$lang.reinstall.hostname}</label>
                <input type="text" id="settings-hostname" placeholder="localhost.localdomain" class="form-control" name="hostname" required>
            </div>
            
            <div class="form-group">
                <label for="settings-hostname">{$lang.reinstall.username}</label>
                <input type="text" id="settings-username" placeholder="{$lang.reinstall.username}" class="form-control" name="username" required>
            </div>
            <div class="form-group">
                <label for="settings-hostname">{$lang.reinstall.password}</label>
                <input type="text" id="settings-password" placeholder="{$lang.reinstall.password}" class="form-control" name="password" required>
            </div>
        </div>
        <div class="form-group">
            <label>{$lang.reinstall.operating_system}</label>
            <select name="reinstallOs" class="form-control">
                {foreach from=$serverImages item=image}
                    {foreach from=$image->versions item=version}
                        {if $version->id != 397 &&  $version->id != 447  && $version->id != 396 && $version->id != 448 }
                        <option value="{$version->id}">{$version->version} ( SERVER )</option>
                        {/if}
                    {/foreach}
                {/foreach}

                 {foreach from=$desktopImages item=image}
                     {foreach from=$image->versions item=version}
                         <option value="{$version->id}">{$version->version} ( DESKTOP )</option>
                     {/foreach}
                 {/foreach}



            </select>
        </div>
       
        <input type="hidden" name="id" value="{$serviceid}"/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="reinstall" />
        </br><input type="submit" value="{$lang.reinstall.install}" class="btn btn-warning">
    </form>
</div>
