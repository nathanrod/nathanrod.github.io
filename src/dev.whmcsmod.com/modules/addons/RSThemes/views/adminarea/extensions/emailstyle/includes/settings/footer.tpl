{****************************************************

Email Style - Settings - Footer
1. Copyright
    1.1. Copyright Text
2. Links
    2.1. Link #1
    2.2. Link #2
    2.3. Link #3
    2.4. Link #4
    2.5. Link #5

****************************************************}

<div class="tab-pane {if $smarty.get.tab == "tabls-3"}is-active{/if}" id="tabls-3">
    {* 1. Copyright *}
    <div class="section">
        <div class="section__header">
            <h3 class="section__title">
                Copyright
                {include file="adminarea/includes/helpers/docs.tpl" link=$extension->getDocs()->settings['footer']['copyright']}
            </h3>
        </div>
        <div class="section__body panel">
            <div class="row">
                <div class="col-md-6">
                    {* 1.1. Copyright Text *}
                    <div class="form-group m-b-0x">
                        <label class="form-label">
                            Copyright Text
                            {if isset($extension->getTooltips()->settings['footer']['copyright_text']['url']) && $extension->getTooltips()->settings['footer']['copyright_text']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['copyright_text']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['copyright_text']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsTextAreaModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="footer_text"
                                data-type="textarea"
                                data-modal-title="Copyright Text"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <textarea 
                            class="form-control" 
                            name=""
                            rows="3" 
                            type="text"
                            placeholder="Footer copy text"
                            data-emailstyle-translations-input="footer_text" 
                        >{$extension->getEmailDataTranslations("footer_text")}</textarea>
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="footer_text" 
                            value="{$extension->getEmailDataTranslations("footer_text","all")|escape:"html"}"
                            name="emaildata[footer_text]"
                        >
                    </div>
                </div>
            </div>
        </div>
    </div>

    {* 2. Links *}
    <div class="section">
        <div class="section__header">
            <h3 class="section__title">
                Links
                {include file="adminarea/includes/helpers/docs.tpl" link=$extension->getDocs()->settings['footer']['links']}
            </h3>
        </div>
        <div class="section__body">

            {* 2.1. Link #1 *}
            <div class="panel panel--collapse">
                <div class="collapse-toggle">
                    <h6 class="top__title">Link #1</h6>
                    <label>
                        <div class="switch" data-toggle="lu-collapse" data-target="#link_1" aria-expanded="true">
                            <input name="footer_link_1_active" class="switch__checkbox" type="checkbox" {if $extension->getConfig('footer_link_1_active') == '1'}checked{/if} value="1">
                            <span class="switch__container"><span class="switch__handle"></span></span>
                        </div>
                    </label>
                </div>

                <div class="collapse d-flex social-email-links p-3x {if $extension->getConfig('footer_link_1_active') == '1'}show{/if}" id="link_1">
                    <div class="form-group p-0x">
                        <label class="form-label">
                            Name
                            {if isset($extension->getTooltips()->settings['footer']['link_name']['url']) && $extension->getTooltips()->settings['footer']['link_name']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_name']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_name']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsInputModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="footer_link_1_name"
                                data-type="inputs"
                                data-modal-title="Link #1"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <input 
                            value="{$extension->getEmailDataTranslations("footer_link_1_name")}"
                            name=""
                            class="form-control" 
                            type="text" 
                            placeholder="Link name"
                            data-emailstyle-translations-input="footer_link_1_name" 
                        >
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="footer_link_1_name" 
                            value="{$extension->getEmailDataTranslations("footer_link_1_name",'all')|escape:"html"}"
                            name="emaildata[footer_link_1_name]"
                        >
                    </div>
                    <div class="form-group p-0x">
                        <label class="form-label">
                            URL
                            {if isset($extension->getTooltips()->settings['footer']['link_url']['url']) && $extension->getTooltips()->settings['footer']['link_url']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_url']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_url']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                        </label>
                        <input value="{$extension->getConfig('footer_link_1_url')}" name="footer_link_1_url" class="form-control" type="text" placeholder="Link url">
                    </div>
                </div>
            </div>

            {* 2.2. Link #2 *}
            <div class="panel panel--collapse">
                <div class="collapse-toggle">
                    <h6 class="top__title">Link #2</h6>
                    <label>
                        <div class="switch" data-toggle="lu-collapse" data-target="#link_2" aria-expanded="true">
                            <input name="footer_link_2_active" class="switch__checkbox" type="checkbox" {if $extension->getConfig('footer_link_2_active') == '1'}checked{/if} value="1">
                            <span class="switch__container"><span class="switch__handle"></span></span>
                        </div>
                    </label>
                </div>
                <div class="collapse d-flex social-email-links p-3x {if $extension->getConfig('footer_link_2_active') == '1'}show{/if}" id="link_2">
                    <div class="form-group p-0x">
                        <label class="form-label">
                            Name
                            {if isset($extension->getTooltips()->settings['footer']['link_name']['url']) && $extension->getTooltips()->settings['footer']['link_name']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_name']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_name']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsInputModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="footer_link_2_name"
                                data-type="inputs"
                                data-modal-title="Link #2"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <input 
                            value="{$extension->getEmailDataTranslations("footer_link_2_name")}"
                            name=""
                            class="form-control" 
                            type="text" 
                            placeholder="Link name"
                            data-emailstyle-translations-input="footer_link_2_name" 
                        >
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="footer_link_2_name"
                            value="{$extension->getEmailDataTranslations("footer_link_2_name",'all')|escape:"html"}"
                            name="emaildata[footer_link_2_name]"
                        >
                    </div>
                    <div class="form-group p-0x">
                        <label class="form-label">
                            URL
                            {if isset($extension->getTooltips()->settings['footer']['link_url']['url']) && $extension->getTooltips()->settings['footer']['link_url']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_url']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_url']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                        </label>
                        <input value="{$extension->getConfig('footer_link_2_url')}" name="footer_link_2_url" class="form-control" type="text" placeholder="Link url">
                    </div>
                </div>
            </div>

            {* 2.3. Link #3 *}
            <div class="panel panel--collapse">
                <div class="collapse-toggle">
                    <h6 class="top__title">Link #3</h6>
                    <label>
                        <div class="switch" data-toggle="lu-collapse" data-target="#link_3" aria-expanded="true">
                            <input name="footer_link_3_active" class="switch__checkbox" type="checkbox" {if $extension->getConfig('footer_link_3_active') == '1'}checked{/if} value="1">
                            <span class="switch__container"><span class="switch__handle"></span></span>
                        </div>
                    </label>
                </div>
                <div class="collapse d-flex social-email-links p-3x {if $extension->getConfig('footer_link_3_active') == '1'}show{/if}" id="link_3">
                    <div class="form-group p-0x">
                        <label class="form-label">
                            Name
                            {if isset($extension->getTooltips()->settings['footer']['link_name']['url']) && $extension->getTooltips()->settings['footer']['link_name']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_name']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_name']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsInputModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="footer_link_3_name"
                                data-type="inputs"
                                data-modal-title="Link #3"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <input 
                            value="{$extension->getEmailDataTranslations("footer_link_3_name")}"
                            name=""
                            class="form-control" 
                            type="text" 
                            placeholder="Link name"
                            data-emailstyle-translations-input="footer_link_3_name" 
                        >
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="footer_link_3_name"
                            value="{$extension->getEmailDataTranslations("footer_link_3_name",'all')|escape:"html"}"
                            name="emaildata[footer_link_3_name]"
                        >
                    </div>
                    <div class="form-group p-0x">
                        <label class="form-label">
                            URL
                            {if isset($extension->getTooltips()->settings['footer']['link_url']['url']) && $extension->getTooltips()->settings['footer']['link_url']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_url']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_url']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                        </label>
                        <input value="{$extension->getConfig('footer_link_3_url')}" name="footer_link_3_url" class="form-control" type="text" placeholder="Link url">
                    </div>
                </div>
            </div>

            {* 2.4. Link #4 *}
            <div class="panel panel--collapse">
                <div class="collapse-toggle">
                    <h6 class="top__title">Link #4</h6>
                    <label>
                        <div class="switch" data-toggle="lu-collapse" data-target="#link_4" aria-expanded="true">
                            <input name="footer_link_4_active" class="switch__checkbox" type="checkbox" {if $extension->getConfig('footer_link_4_active') == '1'}checked{/if} value="1">
                            <span class="switch__container"><span class="switch__handle"></span></span>
                        </div>
                    </label>
                </div>
                <div class="collapse d-flex social-email-links p-3x {if $extension->getConfig('footer_link_4_active') == '1'}show{/if}" id="link_4">
                    <div class="form-group p-0x">
                        <label class="form-label">
                            Name
                            {if isset($extension->getTooltips()->settings['footer']['link_name']['url']) && $extension->getTooltips()->settings['footer']['link_name']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_name']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_name']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsInputModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="footer_link_4_name"
                                data-type="inputs"
                                data-modal-title="Link #4"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <input 
                            value="{$extension->getEmailDataTranslations("footer_link_4_name")}"
                            name=""
                            class="form-control" 
                            type="text" 
                            placeholder="Link name"
                            data-emailstyle-translations-input="footer_link_4_name" 
                        >
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="footer_link_4_name"
                            value="{$extension->getEmailDataTranslations("footer_link_4_name",'all')|escape:"html"}"
                            name="emaildata[footer_link_4_name]"
                        >
                    </div>
                    <div class="form-group p-0x">
                        <label class="form-label">
                            URL
                            {if isset($extension->getTooltips()->settings['footer']['link_url']['url']) && $extension->getTooltips()->settings['footer']['link_url']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_url']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_url']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                        </label>
                        <input value="{$extension->getConfig('footer_link_4_url')}" name="footer_link_4_url" class="form-control" type="text" placeholder="Link url">
                    </div>
                </div>
            </div>

            {* 2.5. Link #5 *}
            <div class="panel panel--collapse">
                <div class="collapse-toggle">
                    <h6 class="top__title">Link #5</h6>
                    <label>
                        <div class="switch" data-toggle="lu-collapse" data-target="#link_5" aria-expanded="true">
                            <input name="footer_link_5_active" class="switch__checkbox" type="checkbox" {if $extension->getConfig('footer_link_5_active') == '1'}checked{/if} value="1">
                            <span class="switch__container"><span class="switch__handle"></span></span>
                        </div>
                    </label>
                </div>
                <div class="collapse d-flex social-email-links p-3x {if $extension->getConfig('footer_link_5_active') == '1'}show{/if}" id="link_5">
                    <div class="form-group p-0x">
                        <label class="form-label">
                            Name
                            {if isset($extension->getTooltips()->settings['footer']['link_name']['url']) && $extension->getTooltips()->settings['footer']['link_name']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_name']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_name']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                            <a 
                                href="#emailStyleTranslationsInputModal" 
                                data-toggle="lu-modal" 
                                class="form-label__translate"
                                data-emailstyle-translations-btn="footer_link_5_name"
                                data-type="inputs"
                                data-modal-title="Link #5"
                            >
                                <span>{$lang.general.translate}</span>
                            </a>
                        </label>
                        <input 
                            value="{$extension->getEmailDataTranslations("footer_link_5_name")}"
                            name=""
                            class="form-control" type="text" 
                            placeholder="Link name"
                            data-emailstyle-translations-input="footer_link_5_name" 
                        >
                        <input 
                            type="hidden" 
                            data-emailstyle-translations-json="footer_link_5_name"
                            value="{$extension->getEmailDataTranslations("footer_link_5_name",'all')|escape:"html"}"
                            name="emaildata[footer_link_5_name]"
                        >
                    </div>
                    <div class="form-group p-0x">
                        <label class="form-label">
                            URL
                            {if isset($extension->getTooltips()->settings['footer']['link_url']['url']) && $extension->getTooltips()->settings['footer']['link_url']['url'] != ""}
                                {assign var="popoverFooter" value="<a class='btn btn--secondary btn--xs' href='{$extension->getTooltips()->settings['footer']['link_url']['url']}' target='_blank'>Learn More</a>"}
                            {else}
                                {assign var="popoverFooter" value=false}
                            {/if}
                            {include 
                                file="adminarea/includes/helpers/popover.tpl" 
                                popoverClasses="notification__popover"
                                popoverBody="{$extension->getTooltips()->settings['footer']['link_url']['content']}"
                                popoverFooter="{$popoverFooter}"
                            }
                        </label>
                        <input value="{$extension->getConfig('footer_link_5_url')}" name="footer_link_5_url" class="form-control" type="text" placeholder="Link url">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>