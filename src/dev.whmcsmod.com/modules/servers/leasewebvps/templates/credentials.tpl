
<div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
            </li>
            <li class="breadcrumb-item active">
                 <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=credentials">{$lang.breadcrumb.credentials}</a>
            </li>
        </ol>
    </nav>


    <div class="card">
  <div class="card-header">
    Credentials
  </div>
  <div class="card-body">
    <p class="card-text">
        <table class="table">
         <tr><th>{$lang.credentials.type}</th><th>{$lang.credentials.username}</th><th>{$lang.credentials.password}</th></tr>
         {foreach from=$credentials item=credential}
             <tr><td>{$credential.type}</td><td>{$credential.username}</td><td>{$credential.password}</td></tr>
         {/foreach}
         </table>

    </p>
    {if $allowPasswordReset}
    <form action="clientarea.php?action=productdetails" method="post">
          <input type="hidden" name="id" value="{$serviceid}"/>
          <input type="hidden" name="modop" value="custom" />
          <input type="hidden" name="ma" value="resetcredentials" />
          </br><input type="submit" value="{$lang.credentials.reset}" class="btn btn-warning">
    </form>
    {/if}

    </div>
  </div>
</div>
