<link rel="stylesheet" href="../modules/servers/leasewebcloud/assets/css/style.css">

<div class="lw-wrap">

  <ul class="lw-breadcrumb">
    <li><a href="clientarea.php?action=productdetails&id={$serviceid}"><i class="fa fa-home"></i> {$lang.breadcrumb.home}</a></li>
    <li><span class="active">{$lang.snapshots.title}</span></li>
  </ul>

  {if $success}
    <div class="lw-alert lw-alert-success">
      <i class="fa fa-check-circle"></i> {$lang.dashboard.success}
    </div>
  {/if}

  <div class="lw-card">
    <div class="lw-card-head">
      <i class="fa fa-camera lw-head-icon"></i>
      <h5>{$lang.snapshots.title}</h5>
    </div>
    <div style="padding:16px 20px 4px;">
      <p style="font-size:13px;color:#64748b;margin:0 0 12px;">{$lang.snapshots.description}</p>
    </div>

    {if $snapshots}
    <div class="lw-card-body">
      <table class="lw-table">
        <thead>
          <tr>
            <th>{$lang.snapshots.name}</th>
            <th>{$lang.snapshots.created}</th>
            <th>{$lang.snapshots.state}</th>
            <th style="width:160px;">{$lang.snapshots.actions}</th>
          </tr>
        </thead>
        <tbody>
          {foreach from=$snapshots item=snapshot}
          <tr>
            <td style="font-weight:600;">{$snapshot.name|default:'—'}</td>
            <td style="font-size:13px;color:#64748b;">{$snapshot.createdAt|default:'—'}</td>
            <td>
              {if $snapshot.state == 'ACTIVE'}
                <span class="lw-badge lw-badge-running"><span class="lw-badge-dot"></span>{$snapshot.state|default:'—'}</span>
              {else}
                <span class="lw-badge lw-badge-other"><span class="lw-badge-dot"></span>{$snapshot.state|default:'—'}</span>
              {/if}
            </td>
            <td>
              <div style="display:flex;gap:6px;flex-wrap:wrap;">
                <form method="post"
                      action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=snapshots"
                      style="margin:0;"
                      onsubmit="return confirm('{$lang.snapshots.confirm_restore}')">
                  <input type="hidden" name="ma" value="restoreSnapshot">
                  <input type="hidden" name="snapshotId" value="{$snapshot.id}">
                  <button type="submit" class="lw-btn lw-btn-warning" style="padding:6px 12px;">
                    <i class="fa fa-undo"></i> {$lang.snapshots.restore}
                  </button>
                </form>
                <form method="post"
                      action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=snapshots"
                      style="margin:0;"
                      onsubmit="return confirm('{$lang.snapshots.confirm_delete}')">
                  <input type="hidden" name="ma" value="deleteSnapshot">
                  <input type="hidden" name="snapshotId" value="{$snapshot.id}">
                  <button type="submit" class="lw-btn lw-btn-danger" style="padding:6px 12px;">
                    <i class="fa fa-trash"></i> {$lang.snapshots.delete}
                  </button>
                </form>
              </div>
            </td>
          </tr>
          {/foreach}
        </tbody>
      </table>
    </div>
    {else}
    <div style="padding:0 20px 16px;">
      <div class="lw-alert lw-alert-info">
        <i class="fa fa-info-circle"></i> {$lang.snapshots.no_snapshots}
      </div>
    </div>
    {/if}

    {* Create snapshot form – only shown when no existing snapshot (API limit: 1 per instance) *}
    {if !$snapshots}
    <div style="padding:0 20px 20px;border-top:1px solid #f0f4f8;margin-top:4px;padding-top:18px;">
      <h6 style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:14px;"><i class="fa fa-plus-circle" style="color:#16a34a;margin-right:6px;"></i>{$lang.snapshots.create}</h6>
      <form method="post"
            action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=snapshots">
        <input type="hidden" name="ma" value="createSnapshot">
        <div class="lw-form-group">
          <label class="lw-label-text">{$lang.snapshots.snapshot_name}</label>
          <input type="text" name="snapshotName" class="lw-input" maxlength="64"
                 placeholder="{$lang.snapshots.snapshot_name}">
        </div>
        <button type="submit" class="lw-btn lw-btn-success">
          <i class="fa fa-camera"></i> {$lang.snapshots.create}
        </button>
      </form>
    </div>
    {/if}
  </div>

</div>
