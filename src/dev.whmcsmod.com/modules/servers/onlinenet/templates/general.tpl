{if $le == "1"}
    {if $error}
        <div class="alert alert-danger">
            {$error}
        </div>
    {/if}
    {if $success}
        <div class="alert alert-success">
            Action completed successfully
        </div>
    {/if}
    {if $mode eq "raid"}
         <div class="alert alert-warning">
             <i class="fa fa-spinner fa-spin"></i> Your server RAID configuration is currently being changed. This will take a few minutes, please DO NOT refresh the page.
         </div>
     {/if}
     {if $mode eq "install"}
          <div class="alert alert-warning">
              <i class="fa fa-spinner fa-spin"></i> Your server is being provisioned. This will take up to 1 hour, DO NOT refresh the page. 
          </div>
      {/if}

     {if $mode eq "normal"}
        <div class="row">
            <div class="col-md-11 text-left">
                     <i class="fas fa-server"></i>
                    Details
            </div>
        </div>
        <div>
            <table class="table table-condensed" style="margin-top:20px;">
                <form action="clientarea.php?action=productdetails" method="post">
                <input type="hidden" name="id" value="{$serviceid}"/>
                <input type="hidden" name="modop" value="custom" />
                <input type="hidden" name="a" value="reboot" />
                <tr><th>Power</th><td>{$serverinfo->power}</td></tr>
                <tr><th>Boot Mode</th><td>{$serverinfo->boot_mode}</td></tr>
                <tr><th>Main Ip Address</th><td>{$serverinfo->ip.0->address}</td></tr>
                <tr><th>Operating system</th><td>{$serverinfo->os->name} {$serverinfo->os->version}</td></tr>
            </table>

            <div class="panel panel-default">
                <div class="panel-heading">Control Panel</div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-4">
                                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reboot" class="btn btn-danger" style="width:100%;">
                                    <i class="fas fa-power-off fa-2x" style="vertical-align: middle;margin-right:20px;"></i> Reboot
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=network" class="btn btn-info" style="width:100%;"> 
                                    <i class="fas fa-network-wired fa-2x" style="vertical-align: middle;margin-right:20px;"></i> Reverse DNS
                                </a>
                           </div>
                           <div class="col-md-4">
                               <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rescue" class="btn btn-danger" style="width:100%;">
                               <i class="fas fa-first-aid fa-2x" style="vertical-align: middle;margin-right:20px;"></i>Rescue
                               </a>
                          </div>
                      </div>
                      <div class="row" style="margin-top:10px;margin-bottom:10px;">
                          {if $backup}
                          <div class="col-md-4">
                              <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=backup"  class="btn btn-info" style="width:100%;">
                                  <i class="fas fa-box  fa-2x"  style="vertical-align: middle;margin-right:20px;"></i> Backup
                              </a>
                          </div>
                         {/if}
                         {if $ipmi}
                         <div class="col-md-4">
                              <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=bmc"  class="btn btn-info" style="width:100%;">
                                  <i class="fas fa-terminal fa-2x" style="vertical-align: middle;margin-right:20px;"></i>Remote Access
                              </a>
                         </div>
                         {/if}
                         <div class="col-md-4">
                             <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall"  class="btn btn-danger" style="width:100%;">
                                 <i class="fas fa-sync fa-2x" style="vertical-align: middle;margin-right:20px;"></i> Reinstall
                             </a>
                         </div>
                     </div>
                     {if $raidenabled}
                     <div class="row">
                         <div class="col-md-4">
                             <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=raid" class="btn btn-danger" style="width:100%;">
                                 <i class="fas fa-layer-group fa-2x" style="vertical-align: middle;margin-right:20px;"></i> RAID Configuration
                             </a>
                         </div>
                     </div>
                     {/if}
                </form>
            </table>
        </div>
    {/if}

{else}
    <div class="alert alert-danger">
       {$le}
    </div>
{/if}

