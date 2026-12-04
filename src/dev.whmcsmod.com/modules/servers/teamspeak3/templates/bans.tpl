<script type='text/javascript' src='modules/servers/teamspeak3/js/app.js'></script>
<div class="tab-pane" id="bans" style="text-align:left">
  <ol class="breadcrumb">
    <li class="breadcrumb-item">
      <a href="clientarea.php?action=productdetails&id={$serviceid}"  class="breadcrumb-item">Home</a>
    </li>
    <li  class="breadcrumb-item active">
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=bans">{$tlang->bans|ucfirst}</a>
    </li>
  </ol>
  <div class="panel panel-default card">
    <div class="panel-heading card-header">
      <strong>{$tlang->bans|ucfirst}</strong>
    </div>
    <div class="panel-body card-body">
      <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="token" value="{$token}" />
        <input type="hidden" name="id" value={$serviceid}/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="ban" />
          <div class="row form-group">
            <div class="col-md-3">
              <select name="bantype" class="form-control">
                <option value="1">{$tlang->ip_address|ucfirst}</option>
                <option value="2">{$tlang->name|ucfirst}</option>
                <option value="3">{$tlang->uid|ucfirst}</option>
              </select>
            </div>
            <div class="col-md-3">
              <input type="text" size=30 maxlength=30 name="bvalue" class="form-control"  placeholder="{$tlang->value|ucfirst}"></input>
            </div>
            <div class="col-md-4">
                <input type="text" size=30 maxlength=30 name="breason" class="form-control" placeholder="{$tlang->reason|ucfirst}"></input>
            </div>

            <div class="col-md-2">
              <button type="submit" name="create_ban" class='btn btn-warning col-xs-12' style='margin-bottom:10px;'><i class="fas fa-plus"></i> {$tlang->add|ucfirst}</button>
            </div>
          </div>
          <div class="row col-md-12">
            <table class="table  table-bordered table-condensed table-list" id="table-bans" style="width:100%;">
              <thead>
                <th>{$tlang->ip_address|ucfirst}</th>
                <th>{$tlang->name|ucfirst}</th>
                <th>{$tlang->uid|ucfirst}</th>
                <th>{$tlang->reason|ucfirst}</th>
                <th>{$tlang->date|ucfirst}</th>
                <th>{$tlang->banned_by|ucfirst}</th>
                <th>&nbsp;</th>
              </thead>
              <tbody>
              {foreach from=$bans item=ban}
                <tr>
                  <td>{$ban.ipv4} </td>
                  <td>{$ban.name} </td>
                  <td>{$ban.uid} </td>
                  <td>{$ban.reason} </td>
                  <td>{$ban.created} </td>
                  <td>{$ban.invokername} </td>
                  <td><input type="radio" name="banId" value="{$ban.id}" checked></td>
                </td>
              {/foreach}
              </tbody>
            </table>
            {if $bans}
              <button type="submit" name="delete_ban" class='btn btn-danger col-xs-12 col-md-4'><i class="fas fa-trash-alt"></i> {$tlang->delete|ucfirst}</button>
            {/if}
          </form>
        </div>
      </div>
    </div>
 </div>

