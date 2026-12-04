<div class="tab-pane" id="reinstall">
    <nav aria-label="breadcrumb">
         <ol class="breadcrumb">
             <li class="breadcrumb-item">
               <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
             </li>
             <li class="breadcrumb-item active">
                  <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall">{$lang.breadcrumb.reinstall}</a>
             </li>
         </ol>
    </nav>

    <div class="card">
        <div class="card-header">
            {$lang.breadcrumb.reinstall}
        </div>
        <div class="card-body">
            <p class="card-text">
                <div class="alert alert-danger">{$lang.reinstall.description}</div>
            </p>
            <form action="clientarea.php?action=productdetails" method="post">
            <div class="form-group">
             <label>{$lang.reinstall.operating_system}</label>
             <select name="reinstallOs" class="form-control">
                 {foreach from=$operatingSystems item=image}
                 <option value="{$image.id}">{$image.name}</option>
                 {/foreach}
             </select>
            </div>
            <input type="hidden" name="id" value="{$serviceid}"/>
            <input type="hidden" name="modop" value="custom" />
            <input type="hidden" name="ma" value="reinstall" />
            </br><input type="submit" value="{$lang.reinstall.install}" class="btn btn-warning">
            </form>
        </div>
    </div>
</div>
