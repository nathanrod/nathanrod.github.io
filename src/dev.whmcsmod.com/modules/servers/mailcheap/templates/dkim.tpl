<script src="modules/servers/mailcheap/templates/assets/js/app.js"></script>
<link rel="stylesheet" href="modules/servers/mailcheap/templates/assets/css/toggle.css">
<style>
.btn-clipboard {
  top: .5rem;
  right: .5rem;
  z-index: 10;
  display: block;
  padding: .25rem .5rem;
  color: #818a91;
  cursor: pointer;
  background-color: transparent;
  border: 0;
  border-radius: .25rem;
}

.btn-clipboard:hover {
  color: #fff;
  background-color: #027de7;
}
</style>

{if $smarty.get.created}
    <div class="alert alert-success">DKIM updated successfully</div>
{/if}

<h4><strong>DKIM Settings</strong></h4>
<div class="alert alert-info">
  <h3 id="what-is-a-dkim-record">What is a DKIM record?</h3>
  <p>A DKIM record is actually a specific type of TXT record to verify that the messages’ content are trustworthy, meaning that they weren’t changed from the moment the message left the initial mail server.</p>
  <h3 id="how-do-i-setup-a-dkim-record">How do I setup a DKIM record?</h3>
  <p>Setting up a DKIM record at your domain registrar/DNS provider (for your domain name) is a very simple process that can be done in under a minute! </p>
  <p><strong>DKIM is unique to each domain</strong></p>
  <h3 id="general-instructions_1">General Instructions</h3>
  <ul>
  <li>Host / Domain → <code>default._domainkey</code> / <code>default._domainkey.yourdomain.com</code></li>
  <li>TXT value / URL → <code>v=DKIM1; k=rsa; p=MIGfM...long hash...DAQAB</code> (Use your own key!)</li>
  <li>Record type → <code>TXT</code></li>
  <li>TTL → <code>1800</code> (in seconds)</li>
  </ul>
</div>
<form class="form-horizontal" role="form" method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&m=1&modop=custom&a=dkim">
<input type="hidden" name="token" value="{$token}" />
<div>
    <div class="panel panel-default" style="background:#F0F0F0;">
    <div class="panel-heading">
        <h3 class="panel-title"><span class="fa fa-envelope-square"></span> DKIM</h3>
    </div>
    <div class="panel-body">
        <div class="col-md-offset-2">
            <div class="form-group">
                <label for="name" class="col-lg-2" style="margin-right:15px;float:left;">Status</label>
                <div class="checkbox checbox-switch switch-success">
                    <label>
                       {if $dkim->status eq "disabled"}
                            <input type="checkbox" name="dkim" />
                       {else}
                            <input type="checkbox" name="dkim" checked="checked"/>
                       {/if}
                       <span></span>
                    </label>
                </div>
            </div>
            {if $dkim->status eq "disabled"}
            {else if $dkim->status eq "pending_key_generation"}
                <div class="form-group">
                    <div class="alert alert-warning col-sm-6">Pending key activation, please wait a few minutes <i class="fas fa-spinner fa-pulse"></i></div>
                    <meta http-equiv="refresh" content="10">
                </div>
            {else}
                <div class="form-group">
                    <label for="name" class="col-lg-2" style="margin-right:15px;">Key</label>
                    <div class="col-md-8">
                      <div class="bd-clipboard">
                        <a class="btn-clipboard" style="float:right;"  data-toggle="tooltip" title="Copy to clipboard">Copy</a>
                       </div>
                      <pre><code>{$dkim->dkim_key}</code></pre>
                    </div>
                </div>
                {if !$dkim_entry}
                    <div class="alert alert-warning">DKIM key not found in your DNS zone</div>
                {/if}
            {/if}

        </div>

</div>
<div class="panel-footer">
<input type="hidden" name="add" value="1">
<input type="submit" class="btn btn-success" value="Save">
<a href="clientarea.php?action=productdetails&id={$serviceid}" class="btn">Cancel</a>
</div>
</form>
</div>
</div>
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();
  $(".btn-clipboard").click(function(e){
      $(".btn-clipboard")
      .attr('title', 'Copied!')
      .tooltip('fixTitle')
      .tooltip('show');
      var copyTextarea = document.createElement("textarea");
      copyTextarea.style.position = "fixed";
      copyTextarea.style.opacity = "0";
      copyTextarea.textContent = $("pre code").text();
      document.body.appendChild(copyTextarea);
      copyTextarea.select();
      document.execCommand("copy");
      document.body.removeChild(copyTextarea);

  });
});
</script>
