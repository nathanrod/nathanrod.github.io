 <div class='licensinglinksbar' style="margin-bottom:10px;">
    <ul class='nav nav-pills'>
      <li role='presentation'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
      <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>
      <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
      <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
      <?php if( $settings['enable_tsdns'] ){ ?>
            <?php if( $settings['tsdns'] ){ ?>
                <li><a href="addonmodules.php?module=teamspeak3&action=listZones"><?php echo $vars['_lang']['txt_menu_manage_tsdns']?></a></li>
            <?php } ?>
            <?php if( $settings['cloudflare'] ){ ?>
                <li role='presentation' class="active"><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
            <?php } ?>

        <?php } ?>

      <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
    </ul>
  </div>



<div class="panel panel-default card">
     <div class="panel-heading card-header">
       <strong>TSDNS</strong>
     </div>
     <div class="panel-body card-body">
         <form method='POST'>
         <input type="hidden" name="action" value="savecfzone" />
         <!--
         <div class="row form-group">
           <div class="col-md-3" style="padding-top:7px;">
              <label>Zone:</label>
            </div>
           <div class="col-md-4">
           <input class="form-control" type="text" name="zone" value="<?php echo $data->zone_name; ?>">
           </div>
         </div>
         -->
         <input type="hidden" name ="zone" value="<?php echo $data->zone_name; ?>">
         <div class="row form-group">
            <div class="col-md-3" style="padding-top:7px;">
               <label>Target:</label>
             </div>
            <div class="col-md-4">
            <input class="form-control" type="text" name="target" value="<?php echo $data->data->name; ?>">
            </div>
          </div>
         <input type="hidden" name="cname-identifier" value="<?php echo $cnameId; ?>">
         <input type="hidden" name="zone-identifier" value="<?php echo $data->zone_id; ?>">
         <input type="hidden" name="record-identifier" value="<?php echo $data->id; ?>">
         <input type="hidden" name="port" value="<?php echo $data->data->port; ?>">
         <input type="submit" name="msettings" value="Update" class='btn btn-warning' style='margin-bottom:10px;'>
         </form>
     </div>
   </div>
</div>
