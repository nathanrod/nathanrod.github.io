{extends file="adminarea/includes/layout.tpl"} 

{block name="template-heading"}
    {include file="adminarea/extensions/emailstyle/includes/breadcrumb.tpl"}
{/block}

{block name="template-tabs"}
    {include file="adminarea/extensions/emailstyle/includes/tabs.tpl"} 
{/block}

{block name="template-content"}
    {if $extension->isActive()}
        <div class="section">
            <form id="emailSettings" 
                data-emailstyle-settings-form="{$helper->url('Template@extension',['templateName'=>$template->getMainName(),'extension'=>$extension->getLinkName()])}"
                method="POST" 
                action="{$helper->url('Template@extension',['templateName'=>$template->getMainName(),'extension'=>$extension->getLinkName()])}{if $smarty.get.tab}&tab={$smarty.get.tab}{/if}" 
                class="form neg-m-b-2x black-label"
            >
                <div class="d-flex">
                    <div class="app-main__sidebar">
                        <div class="tabs tabs--block m-w-200">
                            <div class="tabs__nav" data-options="navStorage:localStorage; localStorageId:custom-slider-23; slideToClickedSlide: true;">
                                <ul class="nav nav--tabs custom-nav-styles" data-emailstyle-settings-tabs>
                                    <div class="nav__header p-0x">Categories</div>
                                    <li class="nav__item {if !isset($smarty.get.tab) || $smarty.get.tab == "tabls-1"}is-active{/if}">
                                        <a class="nav__link" data-emailstyle-settings-tabs-link data-toggle="lu-tab" data-change-hash="true" href="#tabls-1">
                                            <span class="nav__link-text">General</span>
                                        </a>
                                    </li>
                                    <li class="nav__item {if $smarty.get.tab == "tabls-2"}is-active{/if}">
                                        <a class="nav__link" data-emailstyle-settings-tabs-link data-toggle="lu-tab" data-change-hash="true" href="#tabls-2">
                                            <span class="nav__link-text">Social Links</span>
                                        </a>
                                    </li>
                                    <li class="nav__item {if $smarty.get.tab == "tabls-3"}is-active{/if}">
                                        <a class="nav__link" data-emailstyle-settings-tabs-link data-toggle="lu-tab" data-change-hash="true" href="#tabls-3">
                                            <span class="nav__link-text">Footer</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="app-main__content">
                        <div class="tabs__body">
                            <div class="tab-content" data-emailstyle-translations data-system-language="{$extension->getSystemLanguage()}">
                                {include file="./includes/settings/general.tpl"}
                                {include file="./includes/settings/social-links.tpl"}
                                {include file="./includes/settings/footer.tpl"}
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        {else}
        <div class="section">
            <h4 class="section__description">Extension is disabled, click bellow button to activate</h4>
        </div>
    {/if}
{/block}

{block name="template-actions"}
    {if $extension->isActive()}
        <div class="app-main__actions">
            <div class="container">
                <button id="saveChangesButton" onclick="$('#emailSettings').submit(); $(this).addClass('is-loading is-disabled')" class="btn btn--primary" type="submit">
                    <span class="btn__text">Save Changes</span>
                    <span class="btn__preloader preloader"></span>
                </button>
                <button class="btn btn--default btn--outline btn--plain" type="submit">Cancel</button>
            </div>
        </div>
    {/if}
{/block}

{block name="template-modals"}
    {if $extension->isActive()}
        {include file="./includes/modal/translation-inputs.tpl"}
        {include file="./includes/modal/translation-textarea.tpl"}
    {/if}
{/block}

{block name="template-scripts"}
    <script type="text/javascript" src="{$helper->extensionAdminScript('emailstyle', 'email-style.js')}"></script>
{/block}