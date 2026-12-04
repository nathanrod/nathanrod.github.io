<div id="bmc">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=bmc">Remote access</a>
        </li>
    </ol>
    
    {if $bmc->url }
        <div>
            <table class='table'>
                <tr><td>Url:</td><td>{$bmc->url}</td></tr>
                <tr><td>Login:</td><td>{$bmc->login}</td></tr>
                <tr><td>Password:</td><td>{$bmc->password}</td></tr>
                <tr><td>Expiration:</td><td>{$bmc->expiration}</td></tr>
            </table>
        </div>
    {else}
        {if !$bmc}
            <div class="alert alert-warning">IPMI is not available for some servers and can therefore not be modified/configured.</div>
            <div class="alert alert-info">No sessions found</div>
           <form action="clientarea.php?action=productdetails" method="post">
               <input type="hidden" name="id" value="{$serviceid}" />
               <input type="hidden" name="modop" value="custom" />
               <input type="hidden" name="ma" value="BMC" />
               <input type="hidden" name="packId" value="{$packId}" />
               <input class="btn btn-danger" type="submit" value="Create BMC Session" style="float:left;margin-left:10px">
           </form>
       {else}
           Session creation in process, please try in a few minutes
       {/if}
   {/if}
</div>

