<div class="modal modal--xlg" id="emailStyleTranslationsTextAreaModal" data-emailstyle-translation-modal data-type="textarea" data-field="">
    <div class="modal__dialog">
        <div class="modal__content">
            <div class="modal__top top">
                <h6 class="top__title text-default"><span data-emailstyle-translation-modal-title></span>&nbsp;Translation</h6>
                <div class="top__toolbar">
                    <button class="close btn btn--xs btn--icon btn--link" data-dismiss="lu-modal" aria-label="Close">
                        <i class="btn__icon lm lm-close"></i>
                    </button>
                </div>
            </div>
            <div class="modal__body p-b-0x">
                <div class="row" data-emailstyle-translation-modal-form>
                    {foreach $extension->getLanguages() as $whmcsLanguage}
                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label">{ucfirst($whmcsLanguage)}</label>
                                <textarea class="form-control" name={$whmcsLanguage} value="" data-emailstyle-translation-modal-input="{$whmcsLanguage}"></textarea>
                            </div>
                        </div>
                    {/foreach}
                </div>
            </div>
            <div class="modal__actions">
                <button class="btn btn--primary" type="button" data-emailstyle-translation-modal-submit data-btn-loader>
                    <span class="btn__preloader preloader preloader--light"></span>
                    <span class="btn__text">{$lang.general.save_changes}</span>
                </button>
                <a class="btn btn--default btn--outline" data-dismiss="lu-modal">
                    <span class="btn__text">{$lang.general.cancel}</span>
                </a>
            </div>
        </div>
    </div>
</div>