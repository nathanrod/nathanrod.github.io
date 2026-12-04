{extends file="adminarea/includes/layout.tpl"} 

{block name="template-heading"}
    {include file="adminarea/extensions/emailstyle/includes/breadcrumb.tpl"}
{/block}

{block name="template-tabs"}
    {include file="adminarea/extensions/emailstyle/includes/tabs.tpl"} 
{/block}

{block name="template-content"}
    <div class="section">
        <div class="section__header">
            <h3 class="section__title">
                Choose Template
                {include file="adminarea/includes/helpers/docs.tpl" link=$extension->getDocs()->templates['choose_template']}
            </h3>
        </div>
        <div class="section__body section__body--email-templates" data-emailstyle-templates>
            {foreach $extension->getStyleCategories() as $category}
                <h4>{$category['category_name']}</h3>
                <div class="row row--templates">
                    {foreach $extension->getStyles() as $key => $emailTemplate}
                        {$config = $extension->getStyleConfig($key)}
                        {if $config && $config['category'] == $category['category']}
                            <div class="col {if $config['order']}order-{$config['order']}{/if}">
                                <div class="widget widget--checkbox widget--email-style media-overlay {if $extension->getActivatedStyle() == $key}is-active{/if}" data-media-item>
                                    <div class="widget__header">
                                        <div class="widget__media widget__media--lg">
                                            <img 
                                                src="{$whmcsURL}/templates/{$themeName}/core/extensions/{$extension->className}/styles/{$key}/thumb.png" 
                                                alt=""
                                            />
                                            <div class="widget__overlay"  
                                                data-emailstyle-preview
                                                data-ajax-url="{$whmcsURL}/modules/addons/RSThemes/src/Api/adminApi.php?controller=EmailTemplateApi&method=previewTemplate&template={$key}"
                                            >
                                                <div class="widget__content">
                                                    <div class="msg">
                                                        <div class="msg__icon i-circled  bg-primary">
                                                            <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M17.85 16.44L14.31 12.9C15.37 11.54 16 9.85 16 8C16 3.59 12.41 0 8 0C3.59 0 0 3.59 0 8C0 12.41 3.59 16 8 16C9.85 16 11.54 15.37 12.9 14.31L16.44 17.85C16.54 17.95 16.67 18 16.79 18C16.91 18 17.05 17.95 17.14 17.85L17.85 17.14C18.05 16.95 18.05 16.63 17.85 16.44ZM6.5 9H4V7H6.5C6.78 7 7 6.78 7 6.5V4H9V6.5C9 6.78 9.22 7 9.5 7H12V9H9.5C9.22 9 9 9.22 9 9.5V12H7V9.5C7 9.22 6.78 9 6.5 9Z" fill="white"></path>
                                                            </svg>
                                                        </div>
                                                        <div class="msg__body">
                                                            <div class="p-d">Click to enlarge</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="widget__actions widget__actions--raised flex flex-items-xs-between">
                                        <div>
                                            <strong>
                                                {$config['style_name']} Style
                                            </strong>
                                        </div>
                                        {if $extension->getActivatedStyle() == $key}
                                            <span class="btn btn--xs btn--primary btn--no-hover">
                                                <span class="btn__text">Activated</span>
                                                <i class="btn__icon ls ls-check"></i>
                                            </span>
                                        {else}
                                            <form id="styleForm{$key}" method="POST" action="{$helper->url('Template@extension',['templateName'=>$template->getMainName(),'extension'=>$extension->getLinkName(),'exaction'=>'styles'])}">
                                                <input type="hidden" name="exaction" value="activatestyle">
                                                <input type="hidden" name="style" value="{$key}">
                                                <button class="btn btn--xs btn--secondary">
                                                    <span class="btn__text">
                                                        Activate
                                                    </span>
                                                </button>
                                            </form>
                                        {/if}
                                    </div>
                                </div>                           
                            </div>
                        {/if}    
                    {/foreach}
                </div>
            {/foreach}    
        </div>
    </div>
{/block}

{block name="template-scripts"}
    <script type="text/javascript" src="{$helper->extensionAdminScript('emailstyle', 'email-style.js')}"></script>
{/block}

{block name="template-modals"}
    <div class="modal modal--xlg" id="emailPrev" data-emailstyle-preview-modal>
        <div class="modal__dialog">
            <div class="modal__content">
                <div class="modal__top top">
                    <h4 class="top__title h6 m-b-0x">{$lang.modal.email_preview.title}</h4>
                    <div class="top__toolbar">
                        <button class="close btn btn--xs btn--icon btn--link" data-dismiss="lu-modal" aria-label="Close">
                            <i class="btn__icon lm lm-close"></i>
                        </button>
                    </div>
                </div>
                <div class="modal__body p-0x">
                    <div data-emailstyle-preview-frame></div>
                </div>
            </div>
        </div>
    </div>
{/block}