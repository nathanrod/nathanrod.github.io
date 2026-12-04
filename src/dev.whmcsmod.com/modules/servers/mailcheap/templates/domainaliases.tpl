<link rel="stylesheet" type="text/css" href="modules/servers/mailcheap/templates/assets/css/datatables.min.css"/>
<link rel="stylesheet" type="text/css" href="modules/servers/mailcheap/templates/assets/css/style.css"/>
<script type="text/javascript" src="modules/servers/mailcheap/templates/assets/js/datatables.min.js"></script>
<script src="modules/servers/mailcheap/templates/assets/js/app.js"></script>
<script>
$(document).ready(function() {
        $('#example').DataTable({
            "responsive": true,
            "bSort" : true,
            "bInfo" : true,
            "bLengthChange": true,
            "bPaginate": true

        });
        $('#pending-alias').DataTable({
            "responsive": true,
            "bSort" : true,
            "bInfo" : true,
            "bLengthChange": true,
            "bPaginate": true

        });


} );
</script>


{if $smarty.get.created}
     <div class="alert alert-success">Domain alias created successfully</div>
{/if}

{if $smarty.get.updated}
     <div class="alert alert-success">Domain alias updated successfully</div>
{/if}

{if $smarty.get.deleted}
     <div class="alert alert-success">Domain alias deleted successfully</div>
{/if}



<h3>Domain Aliases Management</h3>
<div class="alert alert-info">
<span>Domain aliases enable receiving mail for a domain at your existing domain and its mailboxes
For example, with a domain alias for newdomain.tld pointing to mydomain.tld, emails sent to user@newdomain.tld would be redirected to user@mydomain.tld</span>
</div>
{if !$limit}
<div class="panel panel-default" style="background:#F0F0F0;">
<div class="panel-heading">
<h3 class="panel-title"><span class="fa fa-envelope-square"></span> Create new alias</h3>
</div>
<div class="panel-body">
<div class="col-md-12 row">
<form class="col-md-12" role="form" method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&modop=custom&a=domainaliases">
<input type="hidden" name="token" value="{$token}" />
  <div class="col-md-2">
      <label for="name" class="col-lg-1" style="margin-right:15px;padding-top:10px;">Alias</label>
  </div>
  <div class="col-md-4">
      <input type="text" class="form-control" name="username" id="username" required placeholder="Domain alias">
  </div>
  <div class="col-md-1">
      <i class="fas fa-arrow-right" style="padding-top:10px;"></i>
  </div>
  <div class="col-md-4">
      <input name="primary-domain" class="form-control" required  placeholder="Primary domain" value="{$cdomain}" disabled/>
  </div>
</div>
</div>
<div class="panel-footer">
<input type="hidden" name="add" value="1">
<input type="submit" class="btn btn-success" value="Add">
</div>
</form>
</div>

{else}
       <div class="alert alert-danger">Aliases creation limit reached. Remove one alias to be able to createa another one.</div>
{/if}


<h4><strong>Active Aliases</strong></h4>
<div>
<table id="example" class="table table-striped table-bordered col-md-12" cellspacing="0" width="100%">
<thead>
<tr><th>Alias</th><th>Domain</th><th></th></tr>
</thead>
<tbody>
{foreach from=$aliases->domain_aliases item=alias}
    <tr><td>{$alias->domain_alias}</td><td>{$alias->rcpt_domain}</td><td><a href="clientarea.php?action=productdetails&id={$serviceid}&modop=custom&a=domainaliases&delete={$alias->domain_alias}" class="editor_remove"><i class="fa fa-trash"></i></a></td></tr>
{/foreach}
</tbody>
</table>
</div>

<div>
<h4><strong>Pending Verification</strong></h4>
<table id="pending-alias" class="table table-striped table-bordered" cellspacing="0" width="100%">
<thead>
<tr><th>Alias</th><th>Domain</th><th>Verification type</th><th>Verification code</th><th></th></tr>
</thead>
<tbody>
{foreach from=$aliases->domain_aliases_pending_verification item=alias}
    <tr>
        <td>{$alias->domain_alias}</td><td>{$alias->rcpt_domain}</td><td>DNS TXT</td><td>{$alias->verification_code}</td>
        <td><a data-toggle="modal" data-target="#account-removal-modal" href="#" onClick="updateModal('{$alias->domain_alias}')" class="editor_remove"><i class="fa fa-trash"></i></a></td></tr>
{/foreach}
</tbody>
</table>
</div>


<form action="clientarea.php" method="GET">
 <input type="hidden" name="token" value="{$token}" />
<input type="hidden" name="action" value="productdetails">
<input type="hidden" name="id" value="{$serviceid}">
<input type="hidden" name="modop" value="custom">
<input type="hidden" name="a" value="domainaliases">
<input type="hidden" class="mailbox" name="delete" value="">

<div class="modal fade" tabindex="-1" role="dialog" id="account-removal-modal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
        <h4 class="modal-title">Are you sure?</h4>
      </div>
      <div class="modal-body">
        <p>You are about to permanently delete the alias <i> <span id="mailbox"></span><i>. This action <i>can not</i> be undone!</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-danger"><i class="far fa-trash-alt"></i> Yes, proceed</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>
<script>
function updateModal(account){
    $('#mailbox').text(account);
    $('.mailbox').val(account);
}
</script>

