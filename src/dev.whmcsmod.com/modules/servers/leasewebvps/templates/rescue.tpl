<div>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
            </li>
            <li class="breadcrumb-item active">
              <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=credentials">{$lang.breadcrumb.rescue_mode}</a>
            </li>
        </ol>
     </nav>

    <div class="card">
  <div class="card-header">
    {$lang.breadcrumb.rescue_mode}
  </div>
  <div class="card-body">
    <p class="card-text">{$lang.rescue.description}</p>
    <span><a href="{$consoleUrl}" class="btn btn-primary" target="_blank">{$lang.rescue.launch}</a></span>
  </div>
</div>

 </div>

