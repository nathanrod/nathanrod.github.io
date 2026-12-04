<style>
.header {
      background-color: #f8f9fa;
      font-weight: bold;
      border: 1px solid #dee2e6;
      padding: 10px 0;
    }
.row-item {
      border: 1px solid #dee2e6;
      border-top: none;
      padding: 10px 0;
      align-items: center;
}
.btn-update {
      background-color: #ffc107;
      color: #000;
}
@media only screen and (max-width: 600px) {
         .btn-custom {
             width:100%;
         }
     }

</style>
<div class="tab-pane" id="rdns">
    <nav aria-label="breadcrumb">
         <ol class="breadcrumb">
             <li class="breadcrumb-item">
                 <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
             </li>
             <li class="breadcrumb-item active">
                  <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=rdns">{$lang.breadcrumb.rdns}</a>
             </li>
         </ol>
     </nav>


    <div class="container mt-5">
        <div class="row header text-center">
            <div class="col-md-4">{$lang.rdns.ip}</div>
            <div class="col-md-2">{$lang.rdns.nulled}</div>
            <div class="col-md-4">{$lang.rdns.rdns}</div>
            <div class="col-md-2"></div>
        </div>

    {foreach from=$ips item=ip}
    {if $ip.networkType eq 'PUBLIC'}
    <form action="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&ma=rdns" method="post">
         <input type="hidden" name="id" value="{$serviceid}"/>
         <input type="hidden" name="modop" value="custom" />
         <input type="hidden" name="ma" value="rdns" />
         <input type="hidden" name="ipv4" value="{$ip.ip}"/>
         
         <div class="row row-item">
             <div class="col-md-4">{$ip.ip}</div>
             <div class="col-md-2 text-center">
                 {if $ip.nullRouted}<input type="checkbox" name="nulled" checked>{else}<input type="checkbox" name="nulled">{/if}
             </div>
             <div class="col-md-4">
                 <input type="text" class="form-control" name="rdns" value="{$ip.reverseLookup}">
             </div>
             <div class="col-md-2">
                 <button class="btn btn-info btn-custom">{$lang.rdns.update}</button>
             </div>
         </div>
    </form>
    {/if}
    {/foreach}
    </div>
</div>
