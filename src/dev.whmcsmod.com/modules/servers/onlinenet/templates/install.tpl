<div id="backup">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=install">Install</a>
        </li>
    </ol>
    <form action="clientarea.php?action=productdetails" method="post">
        <table class="table  table-bordered table-condensed">
            <tr>
                <td>Operating system:</td>
                <td>
                    <select name="os">
                    {foreach from=$operatingSystems item=os}
                        {if $os->version != 'Advanced installation'}
                            <option value='{$os->id}'>{$os->version} {$os->arch}</option>
                        {/if}
                    {/foreach}
                    </select>
                </td>
            </tr>
            <tr><td>Hostname:</td><td><input type="text" name="hostname" value='example.com'></td></tr>
            <tr><td>Username:</td><td><input type="text" name="username"> </td></tr>
            <tr><td>Username password:</td><td><input type="password" name="username_password"></td></tr>
            <tr><td>Root password:</td><td><input type="password" name="root_password"></td></tr>
            <tr><td>Panel password(if control panel selected):</td><td><input type="password" name="panel_password"></td></tr>
        </table>
        <div class="alert alert-info">
            <strong>This page let you customize disk partitioning of your server</strong>
            <ul>
                <li>Your disks can have a maximum of <b>4</b> primary partitions.</li>
                <li>Do not create a <code>/var</code> partition, your installation will likely fail.</li>
                <li><code>/</code> must be at least <b>2048MB</b> large.</li>
                <li>Partitions with empty mount points or size will be ignored.</li>
           </ul>
        </div>
        {foreach from=$disks key=dk item=disk}
            <div id='disk-{$dk}'>
                <h3>Disk {$dk}</h3>
                <label style="margin-right:10px;">Capacity: </label>{$hardDisk->capacity} MB
                <table class="table  table-bordered table-condensed">
                    <tr><th>File system</th><th>RAID</th><th>Mount point</th><th>Size(MB)</th></tr>
                    <tr>
                        <td>
                            <select name="{$dk}_fs[]">
                                <option value="ext4">Ext4</option>
                                <option value="ext3">Ext3</option>
                                <option value="ext2">Ext2</option>
                                <option value="xfs">XFS</option>
                                <option value="reiserfs">ReiserFS</option>
                                <option value="swap">SWAP</option>
                            </select>
                        </td>
                        <td>
                            <select  name="{$dk}_raid[]">
                                <option value="0">No</option>
                                {if $allowRaid}
                                <option value="1">0</option>
                                <option value="2" {if $disks > 1}selected{/if}>1</option>
                                {/if}
                            </select>
                        </td>
                        <td>
                            <input type="text" name="{$dk}_mp[]" value="/">
                        </td>
                        <td>
                            <input type="text" name="{$dk}_ps[]" value="{math equation=' x - y' x=$hardDisk->capacity y=1024}">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <select name="{$dk}_fs[]">
                                <option value="ext4">Ext4</option>
                                <option value="ext3">Ext3</option>
                                <option value="ext2">Ext2</option>
                                <option value="xfs">XFS</option>
                                <option value="reiserfs">ReiserFS</option>
                                <option value="swap" selected>SWAP</option>
                            </select>
                        </td>
                        <td>
                             <select  name="{$dk}_raid[]">
                                 <option value="0" selected>No</option>
                                 {if $allowRaid}
                                 <option value="1">0</option>
                                 <option value="2">1</option>
                                 {/if}
                             </select>
                         </td>

                        <td>
                            <input type="text" name="{$dk}_mp[]">
                        </td>
                        <td>
                            <input type="text" name="{$dk}_ps[]" value="1024">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <select name="{$dk}_fs[]">
                                <option value="ext4">Ext4</option>
                                <option value="ext3">Ext3</option>
                                <option value="ext2">Ext2</option>
                                <option value="xfs">XFS</option>
                                <option value="reiserfs">ReiserFS</option>
                                <option value="swap">SWAP</option>
                            </select>
                        </td>
                        <td>
                             <select  name="{$dk}_raid[]">
                                 <option value="0">No</option>
                                 {if $allowRaid}
                                 <option value="1">0</option>
                                 <option value="2" {if $disks > 1}selected{/if}>1</option>
                                 {/if}
                             </select>
                         </td>

                        <td>
                            <input type="text" name="{$dk}_mp[]">
                        </td>
                        <td>
                            <input type="text" name="{$dk}_ps[]">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <select name="{$dk}_fs[]">
                                <option value="ext4">Ext4</option>
                                <option value="ext3">Ext3</option>
                                <option value="ext2">Ext2</option>
                                <option value="xfs">XFS</option>
                                <option value="reiserfs">ReiserFS</option>
                                <option value="swap">SWAP</option>
                            </select>
                        </td>
                        <td>
                             <select  name="{$dk}_raid[]">
                                 <option value="0">No</option>
                                 {if $allowRaid}
                                 <option value="1">0</option>
                                 <option value="2" {if $disks > 1}selected{/if}>1</option>
                                 {/if}
                             </select>
                        </td>

                        <td>
                            <input type="text" name="{$dk}_mp[]">
                        </td>
                        <td>
                            <input type="text" name="{$dk}_ps[]">
                        </td>
                    </tr>
                </table>
            </div>
        {/foreach}
        <div class="alert alert-danger">
            <strong>DANGER</strong>, the install will <strong>ERASE</strong> all your hard disk data!.
        </div>
        <input type="hidden" name="id" value="{$serviceid}" />
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="reinstall" />
        <input type="submit" value="Reinstall" class="btn btn-danger" style="float:left;margin-left:10px;">
    </form>
</div>
<script src='modules/servers/onlinenet/assets/js/install.js'></script>
