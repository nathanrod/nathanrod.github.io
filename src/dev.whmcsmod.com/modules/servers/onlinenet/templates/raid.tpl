<div>
    <form method="POST" action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}">
    <input type="hidden" name="server-id" value="{$serverId}">
    <input type="hidden" name="ma" value="raid">
    <h3>RAID CONFIGURATION</h3>
    <div class="alert alert-info">
        <ul>
            <li>Only compatible modes on each array are listed. If you need another layout please contact our technical assistance.</li>
            <li>By clicking on the button below your server will be restarted, <strong>your data will be erased</strong> and RAID levels will be set according to your configuration. A new operating system installation will be required in order to use your server.</li>
        </ul>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            <i class="fas fa-layer-group fa-2x" style="vertical-align: middle;margin-right:20px;"></i>Array 1
            <div class="pull-right">
            <select class="" name="raid-level">
                 <option value="NORAID" {if $raids.0->raid_level eq "NORAID"}SELECTED{/if}>No RAID</option>
                 <option value="RAID0" {if $raids.0->raid_level eq "RAID0"}SELECTED{/if}>RAID 0</option>
                 <option value="RAID1" {if $raids.0->raid_level eq "RAID1"}SELECTED{/if}>RAID 1</option>
            </select>
            </div>
        </div>
        <div class="panel-body">
        <div class="col-md-12">
            Disks in this array:
            <ul>
                {foreach from=$disks item=disk}
                    {math assign="space" equation='x/y' x=$disk->info->capacity y=1024 format="%.2f"} 
                    <li>{$disk->info->connector} - {$disk->info->type} - {$space} GB</li>
                    <input type="hidden" name="disks[]" value="{$disk->info->id}">
                {/foreach}
            </ul>
        </div>
        </div>
    </div>

    <input type="submit" class="btn btn-danger" value="ERASE ALL MY DATA AND PROCEED TO RAID LEVEL CHANGES">
    </form>
</div>
