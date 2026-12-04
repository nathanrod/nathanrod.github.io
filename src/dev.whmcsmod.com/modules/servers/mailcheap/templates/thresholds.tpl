<script src="modules/servers/mailcheap/templates/assets/js/app.js"></script>
<link rel="stylesheet" href="modules/servers/mailcheap/templates/assets/css/toggle.css">


{if $smarty.get.created}
    <div class="alert alert-success">Spam thresholds updated successfully</div>
{/if}

<h4><strong>Spam thresholds</strong></h4>
<div class="alert alert-info">
    <span>In this area you can manage your spam thresholds settings.</span>
</div>
{if !$thresholds->scores->reject}
<div class="alert alert-danger">
    No custom antispam thresholds set
</div>
{/if}
<form class="form-horizontal" role="form"  method="post" action="{$smarty.server.PHP_SELF}?action=productdetails&id={$serviceid}&m=1&modop=custom&a=thresholds">
<input type="hidden" name="token" value="{$token}" />
<div>
    <div class="panel panel-default" style="background:#F0F0F0;">
    <div class="panel-heading">
        <h3 class="panel-title"><span class="fa fa-shield-alt"></span> Spam thresholds {if $thresholds->status}( {$thresholds->status} ){/if}</h3>
    </div>
    <div class="panel-body">
        <div class="col-md-12">
            <div class="form-group">
                <label for="name" class="col-lg-12">Set score at which mails would be rejected</label></br></br>
                <input type="text" class="col-lg-6t threshold-slider-1" name="reject" value="" />
            </div>
        </div>
        <div class="col-md-12">
             <div class="form-group">
                 <label for="name" class="col-lg-12">Set score at which mails would be greylisted (deferred)</label></br></br>
                 <input type="text" class="col-lg-6 threshold-slider-2" name="greylist" value="" />
             </div>
         </div>

        <div class="col-md-12">
             <div class="form-group">
                 <label for="name" class="col-lg-12">Set score at which mails would be sent to junk folder</label></br></br>
                 <input type="text" class="col-lg-6 threshold-slider-3" name="header" value="" />
             </div>
         </div>


</div>
<div class="panel-footer">
<input type="hidden" name="add" value="1">
<input type="submit" class="btn btn-success" value="Save">
<input type="submit" class="btn btn-danger" name="reset" value="Reset to defaults">
<a href="clientarea.php?action=productdetails&id={$serviceid}" class="btn">Cancel</a>
</div>
</form>
</div>
</div>


<!--Plugin CSS file with desired skin-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/css/ion.rangeSlider.min.css"/>

<!--Plugin JavaScript file-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/ion-rangeslider/2.3.1/js/ion.rangeSlider.min.js"></script>   

<script>
    var fromReject = '{$thresholds->scores->reject}';
    if(!fromReject){
        fromReject = '{$globalThresholds->scores->reject}';
    }

    var fromGrey = '{$thresholds->scores->greylist}';
    if(!fromGrey){
         fromGrey = '{$globalThresholds->scores->greylist}';
    }

    var fromHeader = '{$thresholds->scores->add_header}';
    if(!fromHeader){
         fromHeader = '{$globalThresholds->scores->add_header}';
    }


    $(".threshold-slider-1").ionRangeSlider(
        {
            skin: "modern",
            type: "single",
            min: 1,
            max: 100,
            from: fromReject,
        }
    );
    $(".threshold-slider-2").ionRangeSlider(
         {
             skin: "modern",
             type: "single",
             min: 1,
             max: 100,
             from: fromGrey,
         }
     );
     $(".threshold-slider-3").ionRangeSlider(
         {
             skin: "modern",
             type: "single",
             min: 1,
             max: 100,
             from: fromHeader,
         }
     );


</script>

