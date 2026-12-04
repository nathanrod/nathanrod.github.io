<script type='text/javascript' src='modules/servers/teamspeak3/js/app.js'></script>
<div class="tab-pane" id="snapshots" style="text-align:left">
  <ol class="breadcrumb">
    <li  class="breadcrumb-item">
      <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
    </li>
    <li  class="breadcrumb-item active">
      <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=snapshots">{$tlang->snapshots|ucfirst}</a>
    </li>
  </ol>
  {if $smarty.get.success}
    <div class="alert alert-success">
        {$tlang->action_success|ucfirst}
    </div>
  {/if}
  <div class="panel panel-default card">
    <div class="panel-heading card-header">
      <strong>{$tlang->snapshots|ucfirst}</strong>
    </div>
    <div class="panel-body card-body">
      <form action="clientarea.php?action=productdetails" method="post" enctype="multipart/form-data">
        <input type="hidden" name="token" value="{$token}" />
        <input type="hidden" name="id" value={$serviceid}/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="snapshot" />
        <table class="table  table-bordered table-condensed table-list" id="table-snapshots">
          <thead>
            <th>{$tlang->date|ucfirst}</th><th>&nbsp;</th>
          </thead>
          <tbody>
            {foreach from=$snapshots item=snapshot}
            <tr>
              <td>{$snapshot.date} </td>
              <td><input type="radio" name="snapshotId" value="{$snapshot.id}" checked></td>
            </tr>
            {/foreach}
            </tbody>
        </table>
        <div class="row">
          <div class="col-md-3 col-sm-12">
            <button type="submit" name="create_snapshot" class='btn btn-warning col-xs-12' style='margin-bottom:10px;'><i class="fas fa-plus"></i> {$tlang->create|ucfirst}</button>
          </div>
          {if $snapshots}
            <div class="col-md-3 col-sm-12">
              <button type="submit" name="restore_snapshot" class='btn btn-danger col-xs-12' style='margin-bottom:10px;'><i class="fas fa-undo-alt"></i> {$tlang->restore|ucfirst}</button>
            </div>
            <div class="col-md-3 col-sm-12">
              <button type="submit" name="delete_snapshot"  class='btn btn-danger col-xs-12' style='margin-bottom:10px;'><i class="fas fa-trash-alt"></i> {$tlang->delete|ucfirst}</button>
            </div>
            <div class="col-md-3 col-sm-12">
              <button type="submit" name="download_snapshot" class='btn btn-info col-xs-12' style='margin-bottom:10px;'><i class="fas fa-download"></i> {$tlang->download|ucfirst}</button>
            </div>
          {/if}
         </div>
         <h5><strong>{$tlang->snapshot_upload|ucfirst}</strong></h5>
         <div class="row">
            <div class="col-md-6 col-xs-12">
                <input type="file" name="external-snapshot-file" class="form-control">
            </div>
            <div class="col-md-6 col-xs-12">
              <button type="submit" class="btn btn-danger  col-xs-12" name="restore-external-snapshot" ><i class="fas fa-undo-alt"></i> {$tlang->restore|ucfirst}</button>
            </div>

            </div>
         </div>

       </form>
    </div>
  </div>
</div>

