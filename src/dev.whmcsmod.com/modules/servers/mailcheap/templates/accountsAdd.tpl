<script src="modules/servers/mailcheap/templates/assets/js/app.js"></script>
<style src="modules/servers/mailcheap/templates/assets/css/style.css"></style>

<h4><strong>Email Accounts Management</strong></h4>
<div class="alert alert-info">
    <span>In this area you can manage email accounts associated with your domains.</span>
</div>
<div class="alert alert-warning">
     <span>Passwords must be 12 characters and contain at least 1 number, 1 uppercase letter and 1 lowercase letter,</span>
</div>
<form method="post" class="form-horizontal" role="form"  action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&add=1&modop=custom&a=accounts">
<input type="hidden" name="token" value="{$token}" >
<div>
    <div class="panel panel-default" style="background:#F0F0F0;">
    <div class="panel-heading">
        <h3 class="panel-title"><span class="fa fa-envelope-square"></span> Create new account</h3>
    </div>
    <div class="panel-body">
        <div class="col-md-offset-2">
                <div class="form-group">
                    <label for="name" class="col-lg-2" style="margin-right:15px;">Email</label>
                    <div class="col-lg-8 input-group">
                        <input type="text" class="form-control" name="username" id="username" required>
                        <span class="input-group-addon">@</span>
                        <input type="text" class="form-control" value="{$domain}" disabled>
                    </div>
                </div>
                <div class="form-group">
                    <label for="name" class="col-lg-2">Mailbox size</label>
                    <div class="col-lg-5">
                        <select name="mailbox-type" class="form-control" required>
                            {if $total30 < $limit30}
                            <option value="30">30 GB</option>
                            {/if}
                            {if $total100 < $limit100}
                            <option value="100">100 GB</option>
                            {/if}
                            {if $total30 >=  $limit30 && $total100 >= $limit100}
                            <option>Limit reached!</option>
                            {/if}
                        </select>
                     </div>
                </div>
                <div class="form-group">
                    <label for="name" class="col-lg-2">Password</label>
                    <div class="col-lg-5">
                        <input type="text" class="form-control password" name="password"  {literal}pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{12,}"{/literal} required>
                    </div>
                    <div class="col-lg-4">
                        <a id="generate-password" class="btn btn-success form-control"><i class="fa fa-key"></i>Generate password</a>
                    </div>
                </div>
                <div class="form-group">
                    <label for="name" class="col-lg-2">Password (repeat)</label>
                    <div class="col-lg-5">
                        <input type="password" class="form-control password2" name="password2" {literal}pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{12,}"{/literal} required>
                    </div>
                </div>


        </div>

</div>
<div class="panel-footer">
{if $total30 < $limit30 || total100 < $limit100}
<input type="submit" class="btn btn-success" value="Create">
{/if}
<a href="clientarea.php?action=productdetails&id={$serviceid}&modop=custom&a=accounts" class="btn">Cancel</a>
</div>
</form>
</div>
</div>
