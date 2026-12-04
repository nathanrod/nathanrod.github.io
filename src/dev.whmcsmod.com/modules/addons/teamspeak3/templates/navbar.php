 <div class="navbar">
     <div class="navbar-inner">
         <div class="container" style="height:20px;">
             <ul class="nav">
                 <li class="brand">Teamspeak 3</li>
                 <li ><a href="?module=teamspeak3&action=listServers"><?php echo $LANG['txt_menu_manage_servers'] ?></a></li>
                 <?php if( $vars['tsdns'] ){ ?>
                     <li ><a href="?module=teamspeak3&action=listZones"><?php echo $LANG['txt_menu_manage_tsdns']?></a></li>
                 <?php }elseif( $vars['cloudflare'] ){ ?>
                     <li ><a href="?module=teamspeak3&action=listCloudflareZones"><?php echo $LANG['txt_menu_manage_cloudflare']; }?></a></li>
                  
                 <li><a href="?module=teamspeak3&action=settings"><?php echo $LANG['txt_menu_provisioning_settings'] ?></a></li>
                 <li><a href="?module=teamspeak3"><?php echo $LANG['txt_menu_about'] ?></a></li>
             </ul>
        </div>
    </div>
</div>

