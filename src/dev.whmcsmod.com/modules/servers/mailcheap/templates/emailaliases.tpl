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

} );
</script>


<h3>Email Aliases management</h3>
<div class="alert alert-info">
<span>E-mail aliases allow to user another address for the same e-mail address. For example, you can create an alias for possible spam messages so you can remove it later to stop receiving such messages.</span>
</div>
{if !$accounts}
    <div class="alert alert-info">You have not yet created any mailboxes. 
    <a href="#"  data-action="accounts" data-token="{$token}" data-service="{$serviceid}" data-params="add=1" class="alert-link action-button">Create a Mailbox</a>
{else}


{if !$limit}
<div class="panel panel-default" style="background:#F0F0F0;">
<div class="panel-heading">
<h3 class="panel-title"><span class="fa fa-envelope-square"></span> Create new alias</h3>
</div>
<div class="panel-body">
<div class="col-md-offset-2">
<form class="form-horizontal" role="form" method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&modop=custom&a=emailaliases&add=1">
  <div class="form-group">
      <label for="name" class="col-lg-1" style="margin-right:15px;">Alias</label>
      <div class="col-lg-8 input-group"">

          <input type="text" class="form-control" name="username" id="username" required>
          <span class="input-group-addon">@</span>
          <input type="text" class="form-control" value="{$domain}" disabled>
      </div>
  </div>
        <div class="form-group">
            <label for="name" class="col-lg-1">Mailbox</label>
            <div class="col-lg-5"">
            <input type="text" id="alias-destination"  class="form-control" name="account">
            <!--
                <select class="form-control" name="account" id="username">
                    {foreach from=$accounts item=account}
                        <option value="{$account->username}">{$account->username}</option>
                    {/foreach}
                </select>
            -->
            </div>
        </div>
</div>
</div>
<div class="panel-footer">
<input type="submit" class="btn btn-success" value="Add">
</div>
</form>
</div>

{else}
       <div class="alert alert-danger">Aliases creation limit reached. Remove one alias to be able to createa another one.</div>
{/if}



<div>
<table id="example" class="table table-striped table-bordered col-md-12" cellspacing="0" width="100%">
<thead>
<tr><th>Alias</th><th>Account</th><th></th></tr>
</thead>
<tbody>
{foreach from=$aliases item=alias}
    <tr><td>{$alias->alias}</td><td>{$alias->recipients}</td>
    <td>
        <div class="dropdown">
            <button class="btn dropdown-toggle" type="button" data-toggle="dropdown"><i class="fa fa-cogs"></i>
                <span class="caret"></span>
            </button>
            <ul class="dropdown-menu">
                <li><a href="#" data-action="emailaliases" data-token="{$token}" data-service="{$serviceid}" data-params="edit={$alias->alias}" class="action-button"><i class="fa fa-cog" aria-hidden="true"></i> Edit</a></li>
                <li><a data-toggle="modal" data-target="#account-removal-modal" href="#" onClick="updateModal('{$alias->alias}');" class="editor_remove"><i class="fa fa-trash"></i> Delete</a></li>
            </ul>
        </div>
    </td>
    </tr>
{/foreach}
</tbody>
</table>
</div>

<form method="post"  role="form"  action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&modop=custom&a=emailaliases">
<input type="hidden" name="token" value="{$token}">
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

{/if}

{literal}
<script>
var REGEX_EMAIL = '([a-z0-9!#$%&\'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&\'*+/=?^_`{|}~-]+)*@' +
                  '(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)';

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
        regex = new RegExp('^' + REGEX_EMAIL + '$', 'i');
        match = input.match(regex);
        if (match) return !this.options.hasOwnProperty(match[0]);

        // name <email@address.com>
        regex = new RegExp('^([^<]*)\<' + REGEX_EMAIL + '\>$', 'i');
        match = input.match(regex);
        if (match) return !this.options.hasOwnProperty(match[2]);

        return false;
    },
    create: function(input) {
        if ((new RegExp('^' + REGEX_EMAIL + '$', 'i')).test(input)) {
            return {email: input};
        }
        var match = input.match(new RegExp('^([^<]*)\<' + REGEX_EMAIL + '\>$', 'i'));
        if (match) {
            return {
                email : match[2],
                name  : $.trim(match[1])
            };
        }
        alert('Invalid email address.');
        return false;
    }
});
</script>
{/literal}
