<h2>Notification settings</h2>

<div class="alert alert-info" role="alert">
    Set the region bandwidth threshold to receive email notifications. If the field is left empty, no notifications will be sent for that region.
</div>
<hr>


{if $success}
    <div class="alert alert-success" role="alert">
        Settings saved successfully
    </div>

{/if}

<form method="post" action="clientarea.php?action=productdetails">


{foreach from=$settings item=setting}
<div class="row">
    <div class="col-sm-5">
        <strong>Region threshold {$setting->region|upper}</strong>
    </div>
    <div class="col-sm-7">
        <input type="number" step="any" name="{$setting->region}" value="{$setting->threshold}"> TB
    </div>
</div>
</br>
{/foreach}


<hr>

<div class="row">
    <div class="col-sm-4">
            <input type="hidden" name="id" value="{$serviceid}" required/>
            <button type="submit" name="overview" class="btn btn-default btn-block">
                <i class="fa fa-arrow-circle-left"></i>
                Back to reports
            </button>

        </form>
    </div>
    <div class="col-sm-4">
             <input type="hidden" name="id" value="{$serviceid}" />
             <button type="submit" name="save-settings" class="btn btn-primary btn-block">
                 Save
             </button>

     </div>

</div>

</form>
