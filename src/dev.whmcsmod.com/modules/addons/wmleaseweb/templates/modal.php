<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"


$html .= '
<div class="modal fade" id="import-modal">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Servers import</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="import-modal-body">
        <div class="alert alert-info">Procesing import batch please wait....
        <i class="fa fa-cog fa-spin fa-2x fa-fw"></i></div>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>
';
