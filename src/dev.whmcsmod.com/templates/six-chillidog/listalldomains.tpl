<div class="row">
    <div class="col100">
        <h2 class="formTitle">{$lang->_('Select Domains To Register')}</h2>
        <p class="lead">{$lang->_('Please choose duration of domain')}</p>
        
        <form method="post" id="domainCheckForm" action="orderdomain.php?action=proceedToCart">
            <input type="hidden" id="checkFirstAvailable" value="{$checkFirstAvailable}"/>
            <input type="hidden" id="checkFirstAvailableCondition" value="{$checkFirstAvailableCondition}"/>
            <table class="table table-striped table-framed">
                <thead>
                    <tr>
                        <th></th> 
                        <th>{$lang->_('Domain Name')}</th>
                        <th>{$lang->_('Status')}</th>
                        <th width="180">{$lang->_('More Info')}</th>
                    </tr>
                </thead>
                <tbody>
                    <div id="tldMessagesContainer" style="margin: 20px 0;"></div>
                    {if $tlds}
                            <input type="hidden" id="domainField" value="{$domain}">
                        {foreach from=$tlds item=tld}
                            <input type="checkbox" name="tld[]" value="{$tld}" class="tldInput" style="display:none;" checked >
                        {/foreach}
                    {/if}
                    {assign var=totalPrice value=0}
                    {assign var=availableDomains value=0}
                    {foreach from=$domains item=domain}
                        <tr style="height: 40px;" data-domain="{$domain.domain}{$domain.tld}">
                            <td class="selectToggle">
                            </td>
                            <td class="domainName">
                                <span style="font-size: 16px;">{$domain.domain}{$domain.tld}</span>
                            </td>
                            <td style="font-size: 16px; text-align:center;" class="domainStatus" colspan="2">
                                <img src="modules/addons/TLDsForm/assets/img/spinner.gif">
                            {* </td>
                            <td class="moreInfo"> 
                                <img src="images/loadingsml.gif"> *}
                            </td>
                        </tr> 
                    {/foreach}
                    <tr>
                        <tr style="height: 40px;">
                        <td colspan="4"><span style="float: right; padding: 5px; font-size: 16px;">{$lang->_('Total Cost')}: {$currency.prefix} <span id="totalCostSummary"></span> {$currency.suffix}</td>
                    </tr>
                    </tr>
                </tbody>
            </table>
            
            <a href="orderdomain.php?action=clearSelection&directForm={$directForm}" class="btn btn-primary" style="margin-bottom: 25px">{$lang->_('Clear Selection And Go Back')}</a>    
            <div class="form-actions" id="toCartButton">
                <div class="internalpadding">
                    <button type="submit" class="btn btn-primary btn-block btn-lg"><span class="icon icon-white icon-shopping-cart" style="vertical-align: middle;"></span> {$lang->_('Proceed To The Cart')}</button>
                </div>
            </div>
            <div id="tldOrderSpinner" class="hide"></div>
        </form>
    </div>
</div>