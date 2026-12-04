<div class="row">
    <div class="col100">
        <h2 class="formTitle">{$lang->_('Select Domains To Register')}</h2>
        <p class="lead">{$lang->_('Please choose duration of domain')}</p>
        
        <form method="post" action="orderdomain.php?action=proceedToCart">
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

                    {assign var=totalPrice value=0}
                    {assign var=availableDomains value=0}
                    {foreach from=$domains key=key item=domain}
                        <tr style="height: 40px;">
                            <td>
                                {if $domain.result eq 'Available' && $hr->getTLDPrice($domain.tld)}
                                    <input type="checkbox" name="domain[{$key}]" class="domainSelectToggle" value="{$domain.domain}{$domain.tld}" checked>
                                {/if}
                            </td>
                            <td>
                                <span style="font-size: 16px;">{$domain.domain}{$domain.tld}</span>
                            </td>
                            <td style="font-size: 16px;">
                                {if $domain.result eq 'Available'}
                                    <span class="label label-success domainStatusInfo" style="width: 80px; display: inline-block;">{$lang->_('Available')}</span>
                                    {assign var=$availableDomains value=$availableDomains++}
                                {else}
                                    <span class="label label-danger domainStatusInfo" style="width: 80px; display: inline-block;">{$lang->_($domain.result)}</span>
                                {/if}
                            </td>
                            <td>
                                {if $domain.result eq 'Available'}
                                    <select name="domainreperiod[{$key}]" class="calculateSummary">
                                        {foreach from=$hr->getTLDPrice($domain.tld) key=period item=price name=prices}
                                           {if $smarty.foreach.prices.index eq 0}{assign var=totalPrice value=$totalPrice+$price.register}{/if}
                                           <option value="{$period}" data-price="{$price.register}">{$period} {$LANG.orderyears} - {$currency.prefix} {$price.register} {$currency.suffix}</option> 
                                        {foreachelse}
                                            <option value="">{$lang->_('Not Applicable Pricings')}</option>
                                        {/foreach}
                                    </select>
                                {else}
                                    <a href="http://{$domain.domain}{$domain.tld}" target="_blank">{$lang->_('WWW')}</a> | <a href="" onclick="window.open('orderdomain.php?action=whoisinfo&domain={$domain.domain}{$domain.tld}','whois','width=650,height=485,scrollbars=yes');return false">{$lang->_('WHOIS')}</a> | <a href="orderdomain.php?action=transferDomain&domain={$domain.domain}{$domain.tld}">{$lang->_('TRANSFER')}</a>
                                {/if}
                            </td>
                        </tr>
                    {/foreach}
                    {if $availableDomains > 0 && $totalPrice > 0}
                    <tr style="height: 40px;">
                        <td colspan="4"><span style="float: right; padding: 5px; font-size: 16px;">{$lang->_('Total Cost')}: {$currency.prefix} <span id="totalCostSummary">{$totalPrice}</span> {$currency.suffix}</td>
                    </tr>
                    {/if}
                </tbody>
            </table>
            
            <a href="orderdomain.php?action=clearSelection&directForm={$smarty.get.directForm}" class="btn btn-primary" style="margin-bottom: 25px">{$lang->_('Clear Selection And Go Back')}</a>    
            
            {if $availableDomains > 0 && $totalPrice > 0}
            <div class="form-actions">
                <div class="internalpadding">
                    <button type="submit" class="btn btn-primary btn-block btn-lg"><span class="icon icon-white icon-shopping-cart" style="vertical-align: middle;"></span> {$lang->_('Proceed To The Cart')}</button>
                </div>
            </div>
            {/if}
        </form>
    </div>
</div>