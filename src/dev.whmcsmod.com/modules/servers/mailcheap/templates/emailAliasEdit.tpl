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

{if $smarty.get.created}
     <div class="alert alert-success">Email alias created successfully</div>
{/if}

{if $smarty.get.updated}
     <div class="alert alert-success">Email alias updated successfully</div>
{/if}

{if $smarty.get.deleted}
     <div class="alert alert-success">Email alias deleted successfully</div>
{/if}


<h3>Email Aliases management</h3>
<div class="alert alert-info">
<span>E-mail aliases allow to user another address for the same e-mail address. For example, you can create an alias for possible spam messages so you can remove it later to stop receiving such messages.</span>
</div>
<div class="panel panel-default" style="background:#F0F0F0;">
<div class="panel-heading">
<h3 class="panel-title"><span class="fa fa-envelope-square"></span> Edit alias</h3>
</div>
<div class="panel-body">
<div class="col-md-offset-2">
<form class="form-horizontal" role="form" method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&modop=custom&a=emailaliases">
<input type="hidden" name="token" value="{$token}" />
  <div class="form-group">
      <label for="name" class="col-lg-1" style="margin-right:15px;">Alias</label>
      <div class="col-lg-8 input-group"">

          <input type="text" class="form-control" name="username" id="username" required value="{$aliasEmail}" disabled>
          <input type="hidden"  name="username" value="{$aliasEmail}">
      </div>
  </div>
        <div class="form-group">
            <label for="name" class="col-lg-1">Mailbox</label>
            <div class="col-lg-5"">
            <input type="text" id="alias-destination"  class="form-control" name="account">
            </div>
        </div>
</div>
</div>
<div class="panel-footer">
<input type="hidden" name="update" value="1">
<input type="submit" class="btn btn-success" value="Update">
</div>
</form>
</div>


{literal}
<script>
var REGEX_EMAIL = '([a-z0-9!#$%&\'*+/=?^_`{|}~-]+(?:\.[a-z0-9!#$%&\'*+/=?^_`{|}~-]+)*@' +
                  '(?:[a-z0-9](?:[a-z0-9-]*[a-z0-9])?\.)+[a-z0-9](?:[a-z0-9-]*[a-z0-9])?)';

var recipients = [];
var options = [];

{/literal}
{foreach from=$recipients item=recipient}
    recipients.push('{$recipient}');
    {literal}options.push({email: "{/literal}{$recipient}",name: ""});
{/foreach}

{foreach from=$accounts item=account}
    {literal}options.push({email: "{/literal}{$account->username}",name: ""});
{/foreach}

{literal}

$('#alias-destination').selectize({
    persist: false,
    maxItems: null,
    valueField: 'email',
    labelField: 'email',
    searchField: ['email'],
    items: recipients,
    options: options,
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
