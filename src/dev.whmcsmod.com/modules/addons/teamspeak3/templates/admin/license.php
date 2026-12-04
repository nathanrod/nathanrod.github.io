<div class='licensinglinksbar' style="margin-bottom:10px;">
  <ul class='nav nav-pills'>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3'><?php echo $vars['_lang']['home']; ?></a></li>
    <li role='presentation' ><a href='addonmodules.php?module=teamspeak3&action=servers'><?php echo $vars['_lang']['txt_menu_manage_servers']; ?></a></li>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=settings'><?php echo $vars['_lang']['txt_menu_provisioning_settings']; ?></a></li>
    <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=tsdnssettings'><?php echo $vars['_lang']['txt_menu_tsdns_settings']; ?></a></li>
    <?php if( $settings['enable_tsdns'] ){ ?>
           <?php if( $settings['tsdns'] ){ ?>
               <li><a href="addonmodules.php?module=teamspeak3&action=listZones"><?php echo $vars['_lang']['txt_menu_manage_tsdns']?></a></li>
           <?php } ?>
           <?php if( $settings['cloudflare'] ){ ?>
               <li role='presentation'><a href='addonmodules.php?module=teamspeak3&action=listcloudflarezones'><?php echo $vars['_lang']['txt_menu_manage_cloudflare']; ?></a></li>
           <?php } ?>

       <?php } ?>

    <li role='presentation' class="active"><a href='addonmodules.php?module=teamspeak3&action=license'><?php echo $vars['_lang']['txt_menu_license']; ?></a></li>
  </ul>
</div>

<div class="alert alert-info">
      <?php echo $vars['_lang']['txt_license_description']; ?>
  </div>

<?php if($isValidLicense){?>
<div class="alert alert-success">
       <?php echo $vars['_lang']['txt_license_valid']; ?>
   </div>
<?php }else{ ?>
    <div class="alert alert-danger">
       <?php echo $vars['_lang']['txt_license_invalid']; ?>
   </div>
<?php } ?>
<div>
  <?php if(isset($_GET['success'])){ ?>
    <div class="alert alert-success"><?php echo $vars['_lang']['update_success']; ?></div>
  <?php } ?>
  <form class="form-horizontal" role="form" method="post" action="addonmodules.php?module=teamspeak3&action=savelicensesettings">
  <div class="panel panel-default">
    <div class="panel-heading"><strong><?php echo $vars['_lang']['txt_menu_license_settings']; ?></strong></div>
    <div class="panel-body">
        <div class="form-group">
          <label class="col-lg-2">
            <?php echo $vars['_lang']['license']; ?> 
            <i class="far fa-question-circle" data-toggle="tooltip" data-placement="top" title="<?php echo $vars['_lang']['txt_license_description']; ?>"></i> 
          </label>
          <div class="col-lg-6">
            <input type="text" class="form-control" name="tslicense" value="<?php if(isset($settings['tslicense'])) echo $settings['tslicense']; ?>" required>
          </div>
        </div>
      </div>
    </div>    
    <div>
    <button type="submit" class="btn btn-success"><?php echo $vars['_lang']['update']; ?></button>
    </div>
  </form>
  
</div>


