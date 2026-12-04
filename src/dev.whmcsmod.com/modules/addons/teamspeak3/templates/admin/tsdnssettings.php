<link href='../modules/addons/teamspeak3/css/app.css' rel='stylesheet' type='text/css'>
<div class='licensinglinksbar' style="margin-bottom:10px;">
  <ul class='nav nav-pills'>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
    <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
    <li role='presentation' class="active" ><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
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
      <?php echo $vars['_lang']['txt_tsdns_settings_description']; ?>
  </div>


<div>
  <?php if(isset($_GET['success'])){ ?>
    <div class="alert alert-success"><?php echo $vars['_lang']['update_success']; ?></div>
  <?php } ?>
  <form class="form-horizontal" role="form" method="post" action="addonmodules.php?module=teamspeak3&action=savetsdnssettings">
  <div class="panel panel-default">
    <div class="panel-heading"><strong><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></strong></div>
    <div class="panel-body">
        <div class="form-group">
          <label class="col-lg-3">
            <?php echo $vars['_lang']['enable']; ?> 
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_tsdnsenabledescription']; ?>"></i> 
          </label>
          <div class="col-lg-2">
            <label class="switch">
            <input type="checkbox" name="enable_tsdns" <?php if($settings['enable_tsdns']) echo "checked"; ?>>
              <span class="slider round"></span>
            </label>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_tsdnsdomain']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_tsdnsdomaindescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
              <input type="text" class="form-control" name="tsdns_domain"  value="<?php if(isset($settings['tsdns_domain'])) echo $settings['tsdns_domain']; ?>" >
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_tsdnsdomainip']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_tsdnsdomainipdescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
              <input type="text" class="form-control" name="tsdns_domain_ip"  value="<?php if(isset($settings['tsdns_domain_ip'])) echo $settings['tsdns_domain_ip']; ?>" >
          </div>
        </div>



        <div class="form-group">
          <label class="col-lg-3">
            <?php echo $vars['_lang']['txt_tsdns_enablecloudflare']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_tsdns_enablecloudflaredescription']; ?>"></i>
          </label>
          <div class="col-lg-2">
             <label class="switch">
             <input type="checkbox" name="cloudflare" <?php if($settings['cloudflare']) echo "checked"; ?>>
               <span class="slider round"></span>
             </label>
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_cloudflareemail']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_cloudflareemaildescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
              <input type="text" class="form-control" name="cloudflareEmail"  value="<?php if(isset($settings['cloudflareEmail'])) echo $settings['cloudflareEmail']; ?>" >
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_cloudflareapikey']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_cloudflareapikeydescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
              <input type="password" class="form-control" name="cloudflareApiKey"  value="<?php if(isset($settings['cloudflareApiKey'])) echo $settings['cloudflareApiKey']; ?>" >
          </div>
        </div>

        <div class="form-group">
          <label class="col-lg-3">
            <?php echo $vars['_lang']['txt_tsdns_enableserver']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_tsdns_enableserverdescription']; ?>"></i>
          </label>
          <div class="col-lg-2">
             <label class="switch">
             <input type="checkbox" name="tsdns" <?php if($settings['tsdns']) echo "checked"; ?>>
               <span class="slider round"></span>
             </label>
          </div>
        </div>

       <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_tsdnsurl']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_tsdnsurldescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
              <input type="text" class="form-control" name="tsdns_api_url"  value="<?php if(isset($settings['tsdns_api_url'])) echo $settings['tsdns_api_url']; ?>" >
          </div>
        </div>
        <div class="form-group">
          <label class="col-lg-3"><?php echo $vars['_lang']['txt_settings_tsdnsapikey']; ?>
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_settings_tsdnsapikeydescription']; ?>"></i>
          </label>
          <div class="col-lg-5">
              <input type="text" class="form-control" name="tsdns_api_key"  value="<?php if(isset($settings['tsdns_api_key'])) echo $settings['tsdns_api_key']; ?>" >
          </div>
        </div>

      </div>
    </div>    
    <div>
    <button type="submit" class="btn btn-success"><?php echo $vars['_lang']['update']; ?></button>
    </div>
  </form>
  
</div>


