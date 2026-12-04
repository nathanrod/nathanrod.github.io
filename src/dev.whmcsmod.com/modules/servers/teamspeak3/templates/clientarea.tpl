<script type='text/javascript' src='modules/servers/teamspeak3/js/app.js'></script>
<link rel="stylesheet" href="modules/servers/teamspeak3/css/style.css">
<div>
{if $le == 1}
    {if $tserror}
        <div class="alert alert-danger">
            {$tserror}
        </div><div>
    {else}
        {if $modulecustombuttonresult}
            {if $modulecustombuttonresult == "success"}
                <div class="alert alert-success">
                    Changes Saved Successfully!
                </div>
            {else}
                <div class="alert alert-error">
                    {$modulecustombuttonresult}
                </div>

             {/if}
         {/if}
         {if $smarty.get.success}
             <div class="alert alert-success">
                 Changes Saved Successfully!
             </div>
         {/if}

         {if $smarty.get.error}
             <div class="alert alert-danger">
                 {$smarty.get.error}
             </div>
         {/if}
</div>

{if $tsdnsError}
    <div class="alert alert-danger">{$tsdnsError}</div>
{/if}
<div class="info-box panel panel-default">
    <table class="table table-bordered table-list">
        <tr>
            <th colspan="2">{$tlang->information|ucfirst}</th>
        </tr>
        <tr>
            <td>{$tlang->status|ucfirst}</td>
            <td>
            {if $tstatus == 'online'}
                <label style="color:green">{$tlang->online|ucfirst}</label>
            {else}
                <label style="color:red">{$tlang->offline|ucfirst}</label>
            {/if}
            </td>
        </tr>
        <tr>
            <td>
             {$tlang->ip_address|ucfirst}
             </td>
             <td>
             {$ipv4}
             </td>
        </tr>
        <tr>
             <td>
              {$tlang->link|ucfirst}
              </td>
              <td>
              <a href="ts3server://{$ipv4}/?port={$port}">Join</a>
              </td>
         </tr>

        <tr>
          <td>
              {$tlang->port|ucfirst}
          </td>
          <td>
              {$port}
          </td>
         </tr>
         <tr>
           <td>
               ID
           </td>
           <td>
               {$serverId}
           </td>
          </tr>

          <tr>
            <td>
                {$tlang->password_protected|ucfirst}
            </td>
            <td>
                {if $jpassword}
                     {$tlang->si|ucfirst}
                 {else}
                     {$tlang->no|ucfirst}
                 {/if}

            </td>
           </tr>
           <tr>
              <td>
                  {$tlang->version|ucfirst}
              </td>
              <td>
                  {$serverVersion}
              </td>
             </tr>
           <tr>
              <td>
                  {$tlang->uptime|ucfirst}
              </td>
              <td>
                  {$uptime}
              </td>
             </tr>

           <tr>
             <td>
                 {$tlang->clients_online|ucfirst}
             </td>
             <td>
                 {$vserver->virtualserver_clientsonline}
             </td>
            </tr>
            <tr>
              <td>
                  {$tlang->channels_online|ucfirst}
              </td>
              <td>
                  {$vserver->virtualserver_channelsonline}
              </td>
             </tr>

           {if $tsdns || $cloudflare}
           <tr>
               <td>
                   {$tlang->tsdns|ucfirst}
               </td>
             <td>
                 {$subdomain}.{$tsdnsdomain}
                 <button type="button" class="btn btn-link" data-toggle="modal" data-target="#modal-tsdns">
                 <i class="fas fa-edit"></i></a>
                 </button>
             </td>
           </tr>
           {/if}
       </table>
</div>


<div class="modal" tabindex="-1" role="dialog" id="modal-tsdns">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update TSDNS subdomain</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form method="post">
      <input type="hidden" name="token" value="{$token}" />
      <div class="modal-body">
          <input type="text" name="subdomain" value="{$subdomain}" class="form-control">
      </div>
      <input type="hidden" name="original-subdomain" value="{$subdomain}">
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save changes</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
      </div>
      </form>
    </div>
  </div>
</div>

<div class="action-box">
    <div class="row">
        <div class="col-md-12">
            <h3>{$tlang->service_management|ucfirst}</h3>
        </div>
    </div>

    <div class="row">
        <div class="square-button">
        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=start" class="btn btn-default {if $tstatus == 'online'}disabled{/if}">
            <i class="fas fa-power-off fa-3x" style="color:green;"></i><br>
            {$tlang->start|ucfirst}
        </a>
        </div>
        <div class="square-button">
          <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=stop" class="btn btn-default {if $tstatus != 'online'}disabled{/if}">
              <i class="fas fa-power-off fa-3x" style="color:#d9534f;"></i><br>
              {$tlang->stop|ucfirst}
          </a>

        </div>
        {if $configoption6 != "on"}
        <div class="square-button">
            <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal-reset">
                <i class="fas fa-undo-alt fa-3x" style="color:#d9534f;"></i><br>
                {$tlang->reset_permissions|ucfirst}
            </button>
        </div>
        <div class="square-button">
            <button type="button" class="btn btn-default" data-toggle="modal" data-target="#modal-reinstall">
                 <i class="fas fa-undo-alt fa-3x" style="color:#d9534f;"></i><br>
                 {$tlang->reinstall|ucfirst}
             </button>
        </div>
        {/if}
        <div class="square-button">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=settings" class="btn btn-default">
                <i class="fas fa-sliders-h fa-3x" style="color:#0e5077;"></i><br>
                {$tlang->settings|ucfirst}
            </a>

        </div>

    </div>

    <div class="row">
         <div class="square-button">
         <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=bans" class="btn btn-default col-md-12">
              <i class="fas fa-ban fa-3x" style="color:#d9534f;"></i><br>
             {$tlang->bans|ucfirst}
         </a>
         </div>
         <div class="square-button">
           <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=tokens" class="btn btn-default col-md-12">
               <i class="fas fa-clipboard-list fa-3x" style="color:#0e5077;"></i><br>
               {$tlang->tokens|ucfirst}
           </a>

         </div>
         <div class="square-button">
             <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=snapshots" class="btn btn-default col-md-12">
                 <i class="fas fa-history fa-3x" style="color:#0e5077;"></i><br>
                 {$tlang->snapshots|ucfirst}
             </a>

         </div>
         <div class="square-button">
           <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=logs" class="btn btn-default col-md-12">
               <i class="fas fa-list-alt fa-3x" style="color:#0e5077;"></i><br>
               {$tlang->logs|ucfirst}
           </a>
         </div>
         <div class="square-button">
             <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=viewer" class="btn btn-default col-md-12">
                 <i class="fas fa-code fa-3x" ></i><br>
                 {$tlang->html_viewer|ucfirst}
             </a>

         </div>

     </div>

     {if $isTeaSpeak && $hasMusicBot}
     <div class="row">
         <div class="col-md-12">
             <h3>{$tlang->music_bot|ucfirst}</h3>
         </div>
     </div>

     <div class="row">
         <div class="square-button">
          <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=addbot" class="btn btn-default {if $tstatus != 'online'}disabled{/if}">
              <i class="fas fa-plus-square fa-3x" style="color:green;"></i><br>
              {$tlang->add|ucfirst}
          </a>
          </div>

         <div class="square-button">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=deletebot" class="btn btn-default">
                <i class="fas fa-trash-alt fa-3x" style="color:#d9534f;"></i><br>
                {$tlang->delete|ucfirst}
            </a>
          </div>
     
     </div>
     {/if}
  {/if} 

{else}
	<div class="alert alert-error">
		{$le}
	</div>
	
{/if}
</div>

<!-- Modal -->
<div id="modal-reset" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">{$tlang->reset_permissions|ucfirst}</h4>
      </div>
      <div class="modal-body">
        <div class="alert alert-danger"><p>{$tlang->reset_warning}</p></div>
      </div>
      <div class="modal-footer">
        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reset" class="btn btn-danger">{$tlang->si|ucfirst}</a>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<div id="modal-reinstall" class="modal fade" role="dialog">
   <div class="modal-dialog">

     <!-- Modal content-->
     <div class="modal-content">
       <div class="modal-header">
         <button type="button" class="close" data-dismiss="modal">&times;</button>
         <h4 class="modal-title">{$tlang->reinstall|ucfirst}</h4>
       </div>
       <div class="modal-body">
         <div class="alert alert-danger"><p>{$tlang->reinstall_warning}</p></div>
       </div>
       <div class="modal-footer">
         <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall" class="btn btn-danger">{$tlang->si|ucfirst}</a>
         <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
       </div>
     </div>

   </div>
 </div>

