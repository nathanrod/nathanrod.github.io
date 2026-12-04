<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"
$html .= "
    <div class='alert alert-info' role='alert'>{$vars['_lang']['server_details_description']}</div>
        <div>
            <div id='general'>
                <table class='table table-striped table-bordered table-condensed'>
                    <tr><td class='breadcrumb'>Type: </td><td>{$serverInfo->specs->chassis}</td></tr>
                    <tr><td class='breadcrumb'>Start date: </td><td>" . $serverInfo->contract->startsAt . "</td></tr>
                    <tr><td class='breadcrumb'>End date: </td><td>{$serverInfo->contract->endsAt}</Ttd></tr>
                    <tr><td class='breadcrumb'>Processor type: </td><td>{$serverInfo->specs->cpu->type}</td></tr>
                    <tr><td class='breadcrumb'>Cpus: </td><td>{$serverInfo->specs->cpu->quantity}</td></tr>
                    <tr><td class='breadcrumb'>Memory: </td><td>{$serverInfo->specs->ram->size} {$serverInfo->specs->ram->unit}</td></tr>
                    <tr><td class='breadcrumb'>Hard disk: </td><td>{$serverInfo->specs->hdd[0]->size} {$serverInfo->specs->hdd[0]->unit} {$serverInfo->specs->hdd[0]->type} x {$serverInfo->specs->hdd[0]->amount}</td></tr>
                    <tr><td class='breadcrumb'>Hardware raid: </td><td>" . ( $serverInfo->specs->hardwareRaidCapable?'Yes':'No') . "</td></tr>
                </table>
            </div>
        </div>";

