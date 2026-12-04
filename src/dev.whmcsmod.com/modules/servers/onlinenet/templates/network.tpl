<div  id="network">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">Home</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=network">Reverse Dns</a>
        </li>
    </ol>
    <div class="alert alert-warning">Attention, it is required that a coresponding A record exists for your reverse DNS.
If you have created the A record recently, it may take up to 24 hours before the operation can be completed.</div>
    <form action="clientarea.php?action=productdetails" method="post">
        <input type="hidden" name="id" value="{$serviceid}"/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="editRdns" />
        <select name="rdns_ipv4" style="float:left;">
        {foreach from=$ips item=ip}
            <option value="{$ip.ipv4}">
                {$ip.ipv4} - {$ip.rdns}
             </option>
        {/foreach}
        </select>
        <input type="text" name="rdns_value" style="width:100px;">
        <input class="btn btn-danger" type="submit" value="Update">
    </form>
</div>
