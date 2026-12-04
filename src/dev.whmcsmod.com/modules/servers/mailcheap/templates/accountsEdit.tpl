<script src="modules/servers/mailcheap/templates/assets/js/app.js"></script>
<style src="modules/servers/mailcheap/templates/assets/css/style.css"></style>

<h4><strong>Email Account</strong></h4>
<div class="alert alert-info">
    <span>In this area you can manage email accounts associated with your domains.</span>
</div>
<div class="alert alert-warning">
    <span>Passwords must be 12 characters and contain at least 1 number, 1 uppercase letter and 1 lowercase letter.</span>
</div>
<form class="form-horizontal" role="form">
<input type="hidden" name="token" value="{$token}" />
<div>
    <div class="panel panel-default" style="background:#F0F0F0;">
    <div class="panel-heading">
        <h3 class="panel-title"><span class="fa fa-envelope-square"></span> Update account</h3>
    </div>
    <div class="panel-body">
        <div class="col-md-offset-2">
            <div class="form-group">
                <label for="name" class="col-lg-2">Mailbox size</label>
                <div class="col-lg-5">
                    <select name="mailbox-type" class="form-control" required>
                           <option value="30" {if $account->storagequota_total eq 30000} selected{/if}>30 GB</option>
                            <option value="100" {if $account->storagequota_total eq 100000} selected{/if}>100 GB</option>
                    </select>
                 </div>

            </div>

            <div class="form-group">
                <label for="name" class="col-lg-2">Password</label>
                <div class="col-lg-5">
                    <input type="text" class="form-control password" name="password"  required id="password" onKeyUp='checkPass();'  {literal}pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{12,}"{/literal}>
                </div>
                <div class="col-lg-4">
                    <a id="generate-password" class="btn btn-success form-control"><i class="fa fa-key"></i>Generate password</a>
                </div>
            </div>

            <div class="form-group">
                <label for="name" class="col-lg-2">Repeat password</label>
                <div class="col-lg-5">
                    <input type="password" class="form-control password2" required id="password2" onKeyUp='checkPass();'  {literal}pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{12,}"{/literal}>
                </div>
            </div>
        </div>

</div>
<div class="panel-footer">
<input type="hidden" name="update" value="{$account->username}">
<input type="hidden" name="username" value="{$account->username}">
<input type="hidden" name="action" value="productdetails">
<input type="hidden" name="a" value="accounts">
<input type="hidden" name="modop" value="custom">
<input type="hidden" name="id" value="{$serviceid}">
<input type="submit" class="btn btn-success" value="Update" disabled id="submit">
<a href="clientarea.php?action=productdetails&id={$serviceid}" class="btn">Cancel</a>
</div>
</form>
</div>

<!-- 2fa Management -->
<div>
  <form class="form-horizontal" role="form">
    <input type="hidden" name="token" value="{$token}" />
    <input type="hidden" name="2fa" value="{$account->username}">
    <input type="hidden" name="username" value="{$account->username}">
    <input type="hidden" name="action" value="productdetails">
    <input type="hidden" name="a" value="accounts">
    <input type="hidden" name="modop" value="custom">
    <input type="hidden" name="id" value="{$serviceid}">

  <div>
    <div class="panel panel-default" style="background:#F0F0F0;">
      <div class="panel-heading">
        <h3 class="panel-title"><span class="fa fa-unlock"></span> 2-Factor authentication management</h3>
      </div>
      <div class="panel-body">
        <div class="form-group">
          {if $2fa->status eq "disabled"}
            <div class="alert alert-warning" style="margin-left:10px;margin-right:10px;">To enable the 2-factor authentication, please login in your webmail panel and click the "My account" left side menu item.</div>
          {else}
            <div class="col-lg-5">
              <button class="btn btn-danger" name="disable-2fa">Disable 2FA</button>
            </div>

          {/if}
        </div>
      </div>
    </div>
  </div>
</form>
<!-- 2fa Management -->
<script>
function checkPass() {
    if (document.getElementById('password').value ==
            document.getElementById('password2').value) {
        document.getElementById('submit').disabled = false;
    } else {
        document.getElementById('submit').disabled = true;
    }
}
</script>
