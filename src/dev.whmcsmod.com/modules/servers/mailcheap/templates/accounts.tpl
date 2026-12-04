<link rel="stylesheet" type="text/css" href="modules/servers/mailcheap/templates/assets/css/style.css"/>
<link rel="stylesheet" type="text/css" href="modules/servers/mailcheap/templates/assets/css/dropdown.min.css"/>
<script src="modules/servers/mailcheap/templates/assets/js/dropdown.min.js"></script>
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

        $('td').on('click mousedown mouseup', function(e) {
            if (e.target.type === 'checkbox') {
                e.stopPropagation();
            }
        });
} );
</script>

<div>
	<h4><strong>Email Accounts Management</strong></h4>
	<p>Welcome to Chillimail! In this area you can manage the email accounts associated with your domain.</p>
</div>

{if $smarty.get.error && $smarty.get.error eq "downgrade"}
<div class="alert alert-danger">
    <i class="fas fa-exclamation-triangle"></i>&nbsp;Your mailbox downgrade could not be completed
</div>
{/if}

{if $verificationCode}
     <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle"></i>&nbsp;
        In order to verify your domain, Please add a <code>TXT</code> record to your DNS.
        If you <a class="alert-link" href="https://billing.chillidoghosting.com/knowledgebase/122/How-do-I-tell-if-my-domain-points-to-Chillidog.html" target="_blank">use our NameServers</a>,
        this will be done via the DNS Editor in the
        <a class="alert-link" href="https://billing.chillidoghosting.com/knowledgebase/117/How-do-I-access-my-Control-Panel.html" target="_blank">Control Panel</a>.
        If you use CloudFlare, you will have to do this via their website.
        Your verification code is: <code>{$verificationCode}</code>
    </div>
{else}

{if !$hasMxRecordSet}
    <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle"></i>&nbsp;
            Your domain does not have the correct MX records.
            Please <a class="alert-link" href="https://billing.chillidoghosting.com/knowledgebase/117/How-do-I-access-my-Control-Panel.html">log into the Control Panel</a> and change your MX records to
            Priority <code>0</code> and Destination <code>chillimail.chillidoghosting.com</code>.
    </div>
{/if}

{if $smarty.get.error}
    <div class="alert alert-danger">Mailbox storage limit reached</div>
{/if}


{if $total30 >= $limit30}
<div class="alert alert-warning">
  You're presently using <em>{$total30}</em> 30 GB accounts of <em>{$limit30}</em> 30 GB accounts available. Need more? <a href="upgrade.php?type=configoptions&id={$serviceid}">Upgrade now</a>
 </div>
 {/if}
{if $total100 >= $limit100}
<div class="alert alert-warning">
  You're presently using <em>{$total100}</em> 100 GB accounts of <em>{$limit100}</em> 100 GB accounts available. Need more? <a href="upgrade.php?type=configoptions&id={$serviceid}">Upgrade now</a>
</div>
{/if}
{if $total30 < $limit30 || $total100 < $limit100}
  <a  data-action="accounts" data-token="{$token}" data-service="{$serviceid}" data-params="add=1" class="btn btn-success action-button">Add a Mailbox</a>
{/if}


<h4><strong>Email Accounts</strong> <small>({$used})</small></h4>

<div>

{if !$accounts}
    <div class="alert alert-info">
            You have not yet created any mailboxes.
            <a  data-action="accounts" data-token="{$token}" data-service="{$serviceid}" data-params="add=1" class="alert-link action-button">Create a Mailbox</a>
            now to get started.
    </div>
{else}
    <div class="col-md-12111">
	<table id="example" class="col-md-12 table table-striped table-bordered col-md-12" cellspacing="0" width="100%">
		<thead>
			<tr><th>Username</th><th>Total Quota ( MB )</th><th>Used Quota ( MB )</th><th></th></tr>
		</thead>
	    <tbody>
	    {foreach from=$accounts item=account}
		<tr>
			<td>{$account->username}</td>
			<td>{$account->storagequota_total}</td>
			<td>{$account->storagequota_used}</td>
			<td>
				<div class="dropdown">
					<button class="btn dropdown-toggle" type="button" data-toggle="dropdown"><i class="fa fa-cogs"></i>
						<span class="caret"></span>
					</button>
					<ul class="dropdown-menu">
						<li><a href="#" data-action="accounts" data-token="{$token}" data-service="{$serviceid}" data-params="edit={$account->username}" class="action-button"><i class="fa fa-cog" aria-hidden="true"></i> Manage</a></li>
						<li><a href="#" onClick="updateModal('{$account->username}');" data-toggle="modal" data-target="#account-removal-modal"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a></li>
					</ul>
				</div>
			</td>
		</tr>
	    {/foreach}
	    </tbody>
	</table>
    </div>
{/if}
</div>

<form method="post" class="form-horizontal" role="form"  action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&m=1&modop=custom&a=accounts">
    <input type="hidden" class="mailbox" name="delete" value="{$account->username}">
    <input type="hidden" name="token" value="{$token}">
	<div class="modal fade" tabindex="-1" role="dialog" id="account-removal-modal">
	  <div class="modal-dialog" role="document">
		<div class="modal-content">
		  <div class="modal-header">
			<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
			<h4 class="modal-title">Are you sure?</h4>
		  </div>
		  <div class="modal-body">
			<p>You are about to permanently delete the mailbox <em><span id="mailbox"></span></em>.
			This action <em>can not</em> be undone!</p>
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
{/if}
