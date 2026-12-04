<link rel="stylesheet" type="text/css" href="modules/servers/mailcheap/templates/assets/css/style.css"/>
<link rel="stylesheet" type="text/css" href="modules/servers/mailcheap/templates/assets/css/selectize.css"/>
<script src="modules/servers/mailcheap/templates/assets/js/selectize.js"></script>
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

        $('#whitelist-table').DataTable({
             "responsive": true,
             "bSort" : true,
             "bInfo" : true,
             "bLengthChange": true,
             "bPaginate": true

         });

} );
</script>

{if $smarty.get.created}
     <div class="alert alert-success">Block list created successfully</div>
{/if}

{if $smarty.get.updated}
     <div class="alert alert-success">Block list updated successfully</div>
{/if}

{if $smarty.get.deleted}
     <div class="alert alert-success">Block list deleted successfully</div>
{/if}


<h3>Block lists</h3>
<div class="alert alert-info">
<span>Manage your blocklist</span>
</div>


<div class="panel panel-default" style="background:#F0F0F0;">
<div class="panel-heading">
<h3 class="panel-title"><span class="fa fa-envelope-square"></span> Add a domain to the block list</h3>
</div>
<div class="panel-body">
<div class="col-md-offset-2">
<form class="form-horizontal" role="form"  method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&m=1&modop=custom&a=blocklist">

  <div class="form-group">
      <label for="name" class="col-lg-1" style="margin-right:15px;">Action</label>
          <div class="col-lg-5"">
                 <select class="form-control" name="action-type">
                     <option value="blacklist">Blacklist</option>
                     <option value="whitelist">Whitelist</option>
                 </select>
             </div>

  </div>
  <div class="form-group">
      <label for="name" class="col-lg-1" style="margin-right:15px;">Domains</label>
      <div class="col-lg-5"">
          <input type="text" id="alias-destination"  class="form-control" name="account">
      </div>
  </div>
</div>
</div>
<div class="panel-footer">
<input type="hidden" name="add" value="1">
<input type="hidden" name="token" value="{$token}" />
<input type="submit" class="btn btn-success" value="Add">
</div>
</form>
</div>

<h4>Blacklist {if $blockList->blacklist_status } ( {$blockList->blacklist_status} ) {/if}</h4>
<div>
<table id="example" class="table table-striped table-bordered col-md-12" cellspacing="0" width="100%">
<thead>
<tr><th>Domain</th><th></th></tr>
</thead>
<tbody>
{foreach from=$blockList->blacklisted_sender_domains item=domain}
    <tr><td>{$domain}</td>
    <td><a data-toggle="modal" data-target="#blacklist-removal-modal" href="#" onClick="updateModal('{$domain}');" class="editor_remove"><i class="fa fa-trash"></i></a></td></tr>
{/foreach}
</tbody>
</table>
</div>

<h4>Whitelist {if $blockList->whitelist_status } ( {$blockList->whitelist_status} ) {/if}</h4>
 <div>
 <table id="whitelist-table" class="table table-striped table-bordered col-md-12" cellspacing="0" width="100%">
 <thead>
 <tr><th>Domain</th><th></th></tr>
 </thead>
 <tbody>
 {foreach from=$blockList->whitelisted_sender_domains item=domain}
     <tr><td>{$domain}</td>
     <td><a data-toggle="modal" data-target="#whitelist-removal-modal" href="#" onClick="updateModal('{$domain}');" class="editor_remove"><i class="fa fa-trash"></i></a></td></tr>
 {/foreach}
 </tbody>
 </table>
 </div>



<form method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&m=1&modop=custom&a=blocklist" >
<input type="hidden" class="mailbox" name="delete" value="">
<input type="hidden" name="delete-whitelist" value="1">
<input type="hidden" name="token" value="{$token}" />
<div class="modal fade" tabindex="-1" role="dialog" id="whitelist-removal-modal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
        <h4 class="modal-title">Are you sure?</h4>
      </div>
      <div class="modal-body">
        <p>You are about to permanently delete the domain. This action <i>can not</i> be undone!</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-danger"><i class="far fa-trash-alt"></i> Yes, proceed</button>
      </div>
    </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
</form>


 <form  method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&m=1&modop=custom&a=blocklist">
 <input type="hidden" class="mailbox" name="delete" value="">
 <input type="hidden" name="delete-blacklist" value="1">
 <input type="hidden" name="token" value="{$token}" />
 <div class="modal fade" tabindex="-1" role="dialog" id="blacklist-removal-modal">
   <div class="modal-dialog" role="document">
     <div class="modal-content">
       <div class="modal-header">
         <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
         <h4 class="modal-title">Are you sure?</h4>
       </div>
       <div class="modal-body">
         <p>You are about to permanently delete the domain. This action <i>can not</i> be undone!</p>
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


{literal}
<script>
var REGEX_DOMAIN = '^[a-zA-Z0-9]{1,61}\.[a-zA-Z]{2,}';

$('#alias-destination').selectize({
    persist: false,
    maxItems: null,
    valueField: 'email',
    labelField: 'email',
    searchField: ['email'],
    options: [
{/literal}
    {foreach from=$accounts item=account}
        {literal}{email: '{/literal}{$account->username}{literal}', name: ''},{/literal}
    {/foreach}
{literal}
    ],
    render: {
        item: function(item, escape) {
            return '<div>' +
                (item.email ? '<span class="email">' + escape(item.email) + '</span>' : '') +
            '</div>';
        },
        option: function(item, escape) {
            var label = item.email;
            var caption = item.email;
            return '<div>' +
                (caption ? '<span class="caption">' + escape(caption) + '</span>' : '') +
            '</div>';
        }
    },
    createFilter: function(input) {
        var match, regex;

        // email@address.com
        regex = new RegExp('^' + REGEX_DOMAIN + '$', 'i');
        match = input.match(regex);
        if (match) return !this.options.hasOwnProperty(match[0]);

        // name <email@address.com>
        regex = new RegExp('^([^<]*)\<' + REGEX_DOMAIN + '\>$', 'i');
        match = input.match(regex);
        if (match) return !this.options.hasOwnProperty(match[2]);

        return false;
    },
    create: function(input) {
        if ((new RegExp('^' + REGEX_DOMAIN + '$', 'i')).test(input)) {
            return {email: input};
        }
        var match = input.match(new RegExp('^([^<]*)\<' + REGEX_DOMAIN + '\>$', 'i'));
        if (match) {
            return {
                email : match[2],
                name  : $.trim(match[1])
            };
        }
        alert('Invalid domain.');
        return false;
    }
});
</script>
{/literal}
