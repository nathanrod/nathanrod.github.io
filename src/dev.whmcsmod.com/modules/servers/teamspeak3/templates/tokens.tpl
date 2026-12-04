<script type='text/javascript' src='modules/servers/teamspeak3/js/app.js'></script>
<div class="tab-pane" id="tokens" style="text-align:left">
  <ol class="breadcrumb">
    <li  class="breadcrumb-item">
      <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
    </li>
    <li  class="breadcrumb-item active">
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=tokens">Tokens</a>
    </li>
  </ol>
  <div class="panel panel-default card  card-default">
    <div class="panel-heading card-header">
      <strong>{$tlang->tokens|ucfirst}</strong>
    </div>
    <div class="panel-body card-body">
      <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="token" value="{$token}" />
        <input type="hidden" name="id" value={$serviceid}/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="token" />
        <div class="row form-group">
          <div class="col-md-6">
            <select name="sgid" class="form-control">
            {foreach from=$groups item=group}
              {if $group.type == 1}
                <option value="{$group.sgid}">{$group.name}</option>
              {/if}
            {/foreach}
            </select>
          </div>
          <div class="col-md-4">
            <input class="form-control" type="text" size=30 maxlength=30 name="description" placeholder="{$tlang->description|ucfirst}">
          </div>
          <div class="col-md-2">
            <button type="submit" name="create_token" class='btn btn-warning col-xs-12' style='margin-bottom:10px;'><i class="fas fa-plus"></i> {$tlang->create|ucfirst}</button>
          </div>
        </div>

        <table class="table  table-bordered table-condensed table-list" id="table-tokens" style="width:100%;">
          <thead>
            <th>{$tlang->token_id|ucfirst}</th>
            <th>{$tlang->description|ucfirst}</th>
            <th>&nbsp;</th>
          </thead>
          <tbody>
          {foreach from=$tokens item=token}
            <tr>
              <td>{$token.token} </td>
              <td>{$token.token_description} </td>
              <td><input type="radio" name="tokenId" value="{$token.token}" CHECKED></td>
            </tr>
           {/foreach}
           </tbody>
        </table>
        {if $tokens}
          <button type="submit" name="delete_token" class='btn btn-danger col-xs-12 col-md-4'><i class="fas fa-trash"></i> {$tlang->delete|ucfirst}</button>
        {/if}
      </form>
    </div>
</div>

