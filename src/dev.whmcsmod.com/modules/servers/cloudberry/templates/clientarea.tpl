
<form action="{$resellerDomain}" method="get" target="_blank">
    <input type="hidden" name="txtUser" value="{$username}" />
    <input type="hidden" name="txtPass" value="{$password}" />
    <input type="hidden" name="ToolkitScriptManager1" value="UpdatePanel1|btnLogin" />
    <input type="hidden" name="__ASYNCPOST" value="true" />
    <input type="hidden" name="btnlogin.x" value="19" />
    <input type="hidden" name="btnlogin.y" value="13" />
    <input type="submit" name="LoginButton" value="Login to control panel" />
</form>

<h3>Licenses</h3>
<table  class="table  table-bordered table-condensed">
    <tr><th clas="breadcrumb">ID</th><th>Computer name</th><th>OS</th><th>Type</th><th>Taken</th><th>Trial</th></tr>
    {foreach from=$licenses item=i}
        <tr><td>{$i->ID}</td><td>{$i->ComputerName}</td><td>{$i->OperatingSystem}</td><td>{$i->LicenseType}</td><td>{$i->IsTaken}</td><td>{$i->IsTrial}</td></tr>
    {/foreach}
</table>
{if $downloads }
<h3>Software clients</h3>
<table  class="table  table-bordered table-condensed">
    <tr><th clas="breadcrumb">Operating system</th><th>Version</th><th>Download link</th></tr>
    {foreach from=$builds item=i}
        <tr><td>{$i->Type}</td><td>{$i->Version}</td><td><a href="{$i->DownloadLink}">here</a></td></tr>
    {/foreach}
</table>
{/if}
<h3>User Stats</h3>  
<table  class="table  table-bordered table-condensed">  
    <tr><td class="breadcrumb">Disk Usage: </td><td colspan=3>{$spaceUsed} GB</td></tr>
</table>
