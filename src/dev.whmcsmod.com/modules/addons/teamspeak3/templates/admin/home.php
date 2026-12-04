<div class='licensinglinksbar' style="margin-bottom:10px;">
  <ul class='nav nav-pills'>
    <li role='presentation' class='active'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
    <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>      
    <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
    <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
    <?php if( $settings['enable_tsdns'] ){ ?>
        <?php if( $settings['tsdns'] ){ ?>
            <li ><a href="addonmodules.php?module=teamspeak3&action=listZones"><?php echo $vars['_lang']['txt_menu_manage_tsdns']?></a></li>
        <?php } ?>
        <?php if( $settings['cloudflare'] ){ ?>
            <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
        <?php } ?>

    <?php } ?>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
  </ul>
</div>


<div class="alert alert-info">
    <p><?php echo $vars['_lang']['intro']; ?></p>
    <p><?php echo $vars['_lang']['description']; ?></p>
    <p><?php echo $vars['_lang']['documentation']; ?></p>
</div>


