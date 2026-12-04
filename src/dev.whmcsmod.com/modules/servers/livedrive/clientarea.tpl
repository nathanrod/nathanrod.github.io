<link type="text/css" rel="Stylesheet" href="https://www.livedrive.com/Content/css/ResellersLoginControl.css" />
<div id="LoginBox"></div>
{literal}
<script type="text/javascript" src="https://www.livedrive.com/Scripts/ResellersAPIControls.js"></script>
         <script type="text/javascript">
            // Params
            // Control ID - Name of element to insert control. In this example a div with the id of 'LoginBox'
            // Reseller API key in MD5 format - You can find convertors on line by searching for 'md5 convertor'
            // SSLDefaultValue - true or false. The initial value for SSL
            // IncludeSSL - true or false. Show checkbox for SSL selection.
            // IncludeBusiness - true or false. Show checkbox for Business Admin Login
            // Domain - The domain to post to, this will be prepended with http://files. or http://business.
            //
            // Notes: You must have White Labelling enabled for this control to work
            //
            // SSL default value still applies even when not including SSL. You can force SSL by setting the default value
            // and not including SSL.
            var ok = CreateLivedriveLoginControl('LoginBox','{/literal}{$loginhash}{literal}', false, true, true, '{/literal}{$resellerDomain}{literal}'); 
        </script>
{/literal}

<h3>User Stats</h3>  
    <TABLE  cellspacing="0" cellpadding="0" >  
    
   
    <TR><TD class="breadcrumb">Account type:</TD><TD> {$user.type}</TD></TR>
    {if $user.type eq 'Business'}
        <TR><TD class="breadcrumb">Space used:</TD><TD> {$user.spaceUsed}</TD></TR>
        <TR><TD class="breadcrumb">Total Space:</TD><TD> {$user.totalSpace}</TD></TR>
        <TR><TD class="breadcrumb">Users:</TD><TD> {$user.users}</TD></TR>
        <TR><TD class="breadcrumb">Total Users:</TD><TD> {$user.totalUsers}</TD></TR>
    {else}
        <TR><TD class="breadcrumb">Backup capacity:</TD><TD> {$user.backupCapacity}</TD></TR>
        <TR><TD class="breadcrumb">Backup space used:</TD><TD> {$user.backupSpaceUsed}</TD></TR>
        <TR><TD class="breadcrumb">Briefcase capacity:</TD><TD> {$user.briefcaseCapacity}</TD></TR>
        <TR><TD class="breadcrumb">Briefcase space used:</TD><TD> {$user.briefcaseSpaceUsed}</TD></TR>
     {/if}
</TABLE>




