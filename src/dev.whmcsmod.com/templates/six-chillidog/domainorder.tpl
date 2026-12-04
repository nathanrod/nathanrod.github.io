{literal}
    <script type="text/javascript">
        var TLDsConfig = {
            noRedirectAfterLookup: {/literal}{if $noRedirectAfterLookup == 1}true{else}false{/if}{literal},
            enableMultipleDomainSearch: {/literal}{if $enableMultipleDomainSearch == 1}true{else}false{/if}{literal},
            sortTldsVertically: {/literal}{if $sortTldsVertically == 1}true{else}false{/if}{literal}
        };
    </script>
{/literal}

<div class="row">
    <div class="col100">
        <div id="tldOrderFirstStep">

            <h2 class="formTitle">{$lang->_('Order New Domains')}</h2>

            <form method="post" id="tldFirstStep" {if $enableMultipleDomainSearch != 1}action="orderdomain.php?action=selectDomains"{else}action="orderdomain.php?action=selectDomains"{/if}>
                <div id="tldMessagesContainer" style="margin: 20px 0;"></div>

                <div id="tldOrderFirstStep">

                    <p class="lead">{$lang->_('Please enter desired domain names')}</p>

                    <div class="well textcenter text-center" style="font-size: 11px;">
                        <input class="bigfield span7 form-control "  id="domainField" value="{$domainName}" name="domain" type="text" {if $enableMultipleDomainSearch != 1} placeholder="{$lang->_('eg. mydomain')}" style="display:inline !important; text-align:center !important;" {else} placeholder="{$lang->_('eg. mydomain,another')}" {/if} >
                        <!--<a href="#" class="btn btn-success btn-md tldPushDomain">Add a Domain</a>-->
                        {* <p class="help-block">{$lang->_('Please enter as many domains as you want, confirm every domain with the comma character.')}</p> *}
                    </div>

                    <p class="lead">{$lang->_('Choose at least one TLD to order')}</p>
                    <div class="row">
                        <div style="margin: 15px 0;">
                            <div class="input-prepend input-append col4">
                                <input class="form-control" type="text" style="width: 100%; font-size: 12px" id="quickSearchTLD" placeholder="{$lang->_('Please Provide an Extension')}" >
                                <span class="add-on" style="margin-left: -4px;"><span class="icon icon-search" style="vertical-align: bottom;"></span></span>
                            </div>
                        </div>
                    </div>   
                    <div class="row">
                        <ul class="list-group col4" style="margin-left: 0;">
                            <li class="list-group-item"><span class="badge">{$categoriesCount->total}</span> <a href="orderdomain.php?action=showDomainsFromCategory&catid=all" class="loadDomainsForCategory" data-category="all">{$lang->_('All Categories')}</a></li>
                                {foreach from=$categories item=category}
                                    {if $category->parent_id eq 0}
                                        {if $category->assigned_domains_to_parent neq 0}
                                            <li class="list-group-item"><span class="badge">{$category->assigned_domains_to_parent}</span> <a href="orderdomain.php?action=showDomainsFromCategory&catid={$category->id}" class="loadDomainsForCategory" data-category="{$category->id}" data-parent="yes">{$category->title}</a></li>
                                        {/if}
                                    {else}
                                        {if $category->assigned_domains neq 0}
                                            <li class="list-group-item" style="padding-left:50px;display:none;" data-parentcategory="{$category->parent_id}"><span class="badge">{$category->assigned_domains}</span> <a href="orderdomain.php?action=showDomainsFromCategory&catid={$category->id}" class="loadDomainsForCategory" data-category="{$category->id}" data-parent="no">{$category->title}</a></li>
                                        {/if}
                                    {/if}
                                {/foreach}
                        </ul>

                         <div class="tab-content col70" id="tldsContentContainer" >
                            <p style="margin: 0 20px;" id="noDomainsInfoBox" class="alert alert-warning hide"><span class="icon icon-warning-sign icon-white"></span> {$lang->_('This category has no available domains')}</p>
                            {if $sortTldsVertically}
                            <ul class="tldsVertically">
                                <li style="display: inline-block;" >
                                {/if}
                                    <div class="span2" id="toggleAllTLDCheck">
                                        <label class="domainLabel {if $sortTldsVertically}tldDiv{/if}"><input type="checkbox" value="" class="indeterminate selectAll" style="display: inline;"> <span class="domainName">{$lang->_('All')}</span></label>
                                    </div>
                                {if $sortTldsVertically}
                                </li>
                                {/if}
                                {foreach from=$domains item=domain}
                                    {if $sortTldsVertically}
                                    <li style="display: inline-block;" class="tldDiv {if $domain.doubled}skipInSearchAll{/if}" data-extension="{$domain.extension}" data-category="{$domain.category}" data-categoryID="{$domain.categoryID}" data-parentID="{$domain.parentID}">
                                    {/if}
                                        <div class="span2 tldDiv {if $domain.doubled}skipInSearchAll{/if}" data-extension="{$domain.extension}" data-category="{$domain.category}" data-categoryID="{$domain.categoryID}" data-parentID="{$domain.parentID}">
                                            <label class="domainLabel {if $sortTldsVertically}tldDiv{/if}"><input type="checkbox" name="tld[]" value="{$domain.extension}" class="tldInput" style="display: inline;"> <span class="domainName">{$domain.extension}</span>{*  {$domain.msetupfee} *}</label>
                                        </div>
                                    {if $sortTldsVertically}
                                    </li>
                                    {/if}
                                {/foreach}
                            {if $sortTldsVertically}
                            </ul>
                            {/if}

                            <!--<div class="textcenter"><span><img src="images/loadingsml.gif"> Loading</span></div>-->
                        </div>
                    </div>
                    <div class="clear"></div>
                    
                    <div class="form-actions col0">
                        <div class="internalpadding">
                            <button type="submit" {if $enableMultipleDomainSearch != 1}class="btn btn-primary btn-block btn-lg tldFormCheckAvailabilityOne"{else}class="btn btn-primary btn-block btn-lg tldFormCheckAvailability"{/if}><span class="icon icon-white icon-check" style="vertical-align: middle;"></span> {$lang->_('Check Availability')}</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="clear"></div>

        <div id="tldOrderSecondStepPreloader" class="text-center"></div>

        <div id="tldOrderSecondStep" class="hide">
            <div class="" id="tldsSelectContainer">
                {$lang->_('Please Wait Loading')}
            </div>
        </div>
        <div id="tldOrderSpinner" class="hide"></div>
    </div>
</div>