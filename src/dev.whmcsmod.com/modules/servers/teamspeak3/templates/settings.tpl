<script type='text/javascript' src='modules/servers/teamspeak3/js/app.js'></script>
<div class="tab-pane" id="settings" style="text-align:left">
  <ol class="breadcrumb">
    <li  class="breadcrumb-item">
      <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
    </li>
    <li  class="breadcrumb-item active">
        <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=settings">Settings</a>
    </li>
  </ol>
  <div class="panel panel-default card">
    <div class="panel-heading card-header">
      <strong>{$tlang->settings|ucfirst}</strong>
    </div>
    <div class="panel-body card-body">
      <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="token" value="{$token}" />
        <input type="hidden" name="id" value={$serviceid}/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="settings" />
        <div class="row form-group">
          <div class="col-md-3" style="padding-top:7px;">
           <label>{$tlang->hostname|ucfirst}:</label>
         </div>
        <div class="col-md-4">
          <input class="form-control" type="text" name="hostname" value="{$hostname}">
        </div>
    </div>
    <div class="row form-group">
      <div class="col-md-3" style="padding-top:7px;">
        <label>{$tlang->host_message_mode|ucfirst}:</label>
      </div>
      <div class="col-md-4">
        <select name="hmessagemode" class="form-control">
          <option value="1" {if $hmessagemode eq 1}SELECTED{/if}>{$tlang->host_message_1|ucfirst}</option>
          <option value="2" {if $hmessagemode eq 2}SELECTED{/if}>{$tlang->host_message_2|ucfirst}</option>
          <option value="3" {if $hmessagemode eq 3}SELECTED{/if}>{$tlang->host_message_3|ucfirst}</option>
         </select>
      </div>
    </div>
    <div class="row form-group">
      <div class="col-md-3" style="padding-top:7px;">
        <label>{$tlang->welcome_message|ucfirst}:</label>
      </div>
      <div class="col-md-4">
        <input class="form-control" type="text" name="wmessage" value="{$wmessage}">
      </div>
    </div>
    <div class="row form-group">
      <div class="col-md-3" style="padding-top:7px;">
        <label>{$tlang->join_password|ucfirst}:</label>
      </div>
      <div class="col-md-4">
        <input class="form-control" type="text" name="jpassword">
      </div>
    </div>
    <input type="submit" name="msettings" value="{$tlang->update|ucfirst}" class='btn btn-warning' style='margin-bottom:10px;'>
    </form>
    </div>
  </div>
</div>

