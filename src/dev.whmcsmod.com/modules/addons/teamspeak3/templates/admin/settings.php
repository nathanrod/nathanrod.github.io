<div class='licensinglinksbar' style="margin-bottom:10px;">
  <ul class='nav nav-pills'>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
    <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>
    <li role='presentation' class="active"><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
    <?php if( $settings['enable_tsdns'] ){ ?>
          <?php if( $settings['tsdns'] ){ ?>
              <li><a href="addonmodules.php?module=teamspeak3&action=listZones"><?php echo $vars['_lang']['txt_menu_manage_tsdns']?></a></li>
          <?php } ?>
          <?php if( $settings['cloudflare'] ){ ?>
              <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
          <?php } ?>

      <?php } ?>

    <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
  </ul>
</div>


 <div class="alert alert-info">
     <?php echo $vars['_lang']['txt_provisioning_settings_description']; ?>
 </div>

<div>
  <?php if(isset($_GET['success'])){ ?>
    <div class="alert alert-success"><?php echo $vars['_lang']['update_success']; ?></div>
  <?php } ?>
  <form class="form-horizontal" role="form" method="post" action="addonmodules.php?module=teamspeak3&action=savesettings">
  <div class="panel panel-default">
    <div class="panel-heading"><strong><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></strong></div>
    <div class="panel-body">
        <div class="form-group">
          <label class="col-lg-3">
            <?php echo $vars['_lang']['txt_settings_minport']; ?> 
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_minportrangedescription']; ?>"></i> 
          </label>
          <div class="col-lg-2">
            <input type="number" class="form-control" name="minport" value="<?php if(isset($settings['minport'])) echo $settings['minport']; ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3">
            <?php echo $vars['_lang']['txt_settings_maxport']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_maxportrangedescription']; ?>"></i>
          </label>
          <div class="col-lg-2">
            <input type="number" class="form-control" name="maxport" value="<?php if(isset($settings['maxport'])) echo $settings['maxport']; ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_hostname']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_hostnamedescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
              <input type="text" class="form-control" name="defaultName"  value="<?php if(isset($settings['defaultName'])) echo $settings['defaultName']; ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_hostmessage']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_hostmessagedescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
          <input type="text" class="form-control" name="hostMessage"  value="<?php if(isset($settings['hostMessage'])) echo $settings['hostMessage']; ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_hostmessagemode']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_hostmessagemodedescription']; ?>"></i>
          </label>
  
          <div class="col-lg-2">
              <select name="hostMessageMode" class="form-control">
                <option value="0" <?php if(isset($settings['hostMessageMode']) && ($settings['hostMessageMode'] == 0)) echo "selected"; ?> ><?php echo $vars['_lang']['txt_settings_none']; ?></option>
                <option value="1" <?php if(isset($settings['hostMessageMode']) && ($settings['hostMessageMode'] == 1)) echo "selected"; ?> ><?php echo $vars['_lang']['txt_settings_chat']; ?></option>
                <option value="2" <?php if(isset($settings['hostMessageMode']) && ($settings['hostMessageMode'] == 2)) echo "selected"; ?>><?php echo $vars['_lang']['txt_settings_modal']; ?></option>
              </select>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_welcomemessage']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_welcomemessagedescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
          <input type="text" class="form-control" name="welcomeMessage" value="<?php if(isset($settings['welcomeMessage'])) echo $settings['welcomeMessage']; ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_bannerurl']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_bannerurldescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
          <input type="text" class="form-control" name="bannerUrl" value="<?php if(isset($settings['bannerUrl'])) echo $settings['bannerUrl']; ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_bannerurlgfx']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_bannergfxurldescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
          <input type="text" class="form-control" name="bannerGfxUrl" value="<?php if(isset($settings['bannerGfxUrl'])) echo $settings['bannerGfxUrl']; ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_hostbuttontooltip']; ?>
             <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_buttontooltipdescription']; ?>"></i>
          </label>
          <div class="col-lg-2">
          <input type="text" class="form-control" name="tooltip" value="<?php if(isset($settings['tooltip'])) echo $settings['tooltip']; ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_hostbuttonurl']; ?>
             <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_buttonurldescription']; ?>"></i>
          </label>
          <div class="col-lg-2">
          <input type="text" class="form-control" name="tooltipUrl" value="<?php if(isset($settings['tooltipUrl'])) echo $settings['tooltipUrl']; ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_hostbuttoniconurl']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_iconurldescription']; ?>"></i>
          </label>
          <div class="col-lg-2">
          <input type="text" class="form-control" name="tooltipIcon" value="<?php if(isset($settings['tooltipIcon'])) echo $settings['tooltipIcon']; ?>">
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_defaultdownloadquota']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_downloadquotadescription']; ?>"></i>
          </label>
          <div class="col-lg-1">
          <input type="number" class="form-control" name="dquota" value="<?php if(isset($settings['dquota'])) echo $settings['dquota']; ?>" required>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_defaultuploadquota']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_uploadquotadescription']; ?>"></i>
          </label>
          <div class="col-lg-1">
          <input type="number" class="form-control" name="uquota" value="<?php if(isset($settings['uquota'])) echo $settings['uquota']; ?>" required>
          </div>
        </div>
        <div class="form-group">
           <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_poweredby']; ?>
             <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_poweredby_description']; ?>"></i>
           </label>
           <div class="col-lg-3">
           <input type="text" class="form-control" name="poweredby" value="<?php if(isset($settings['poweredby'])) echo $settings['poweredby']; ?>" required>
           </div>
         </div>
      </div>
    </div>    
    <div>
    <button type="submit" class="btn btn-success"><?php echo $vars['_lang']['update']; ?></button>
    </div>
  </form>
  
</div>


