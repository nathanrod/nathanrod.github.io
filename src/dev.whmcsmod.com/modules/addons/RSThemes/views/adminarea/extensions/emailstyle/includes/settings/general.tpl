<div class="tab-pane {if !isset($smarty.get.tab) || $smarty.get.tab == "tabls-1"}is-active{/if}" id="tabls-1">
    <div class="section">
        <div class="section__header">
            <h3 class="section__title">
                General
                {include file="adminarea/includes/helpers/docs.tpl" link=$extension->getDocs()->settings['general']['general']}
            </h3>
        </div>
        <div class="section__body panel">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            <span>Header text</span>
                            {if isset($extension->getTooltips()->settings['general']['header_text']['url']) && $extension->getTooltips()->settings['general']['header_text']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['general']['header_text']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['general']['header_text']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsTextAreaModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="header_text"
                                data-type="textarea"
                                data-modal-title="Header Text"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <textarea 
                            placeholder="Header text" 
                            class="form-control" 
                            type="text"
                            name=""
                            data-emailstyle-translations-input="header_text" 
                            rows="4"
                        >{$extension->getEmailDataTranslations("header_text")}</textarea>
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="header_text" 
                            value="{$extension->getEmailDataTranslations("header_text",'all')|escape:"html"}"
                            name="emaildata[header_text]"
                        >
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group m-b-0x">
                        <label class="form-label">
                            <span>Header link text</span>
                            {if isset($extension->getTooltips()->settings['general']['header_link_text']['url']) && $extension->getTooltips()->settings['general']['header_link_text']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['general']['header_link_text']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['general']['header_link_text']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsTextAreaModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="header_link_text"
                                data-type="textarea"
                                data-modal-title="Header Link Text"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <textarea 
                            class="form-control" 
                            placeholder="Header link text" 
                            name=""
                            rows="4"
                            type="text"
                            data-emailstyle-translations-input="header_link_text" 
                        >{$extension->getEmailDataTranslations("header_link_text")}</textarea>
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="header_link_text" 
                            value="{$extension->getEmailDataTranslations("header_link_text",'all')|escape:"html"}"
                            name="emaildata[header_link_text]"
                        >
                    </div>
                </div>
            </div>
            <div class="form-group d-flex m-t-3x p-0x hidden">
                <span class="form-label text-default form-text m-b-0x m-r-6x">
                    RTL Support
                    {include file="adminarea/includes/helpers/tooltip.tpl" tooltip='rtl support'}
                </span>
                <label>
                    <div class="switch switch--primary">
                        <input class="switch__checkbox" name="rtl" type="checkbox" {if $extension->getConfig('rtl') == '1'}checked{/if} value="1">
                        <span class="switch__container"><span class="switch__handle"></span></span>
                    </div>
                </label>
            </div>
        </div>
    </div>
</div>