<?php

$html .= "
   </br>
    <div class='alert alert-info' role='alert'>{$vars['_lang']['server_details_description']}</div>
        <div>
            <div id='general'>
                <table class='table table-striped table-bordered table-condensed'>
                    <tr><td class='breadcrumb'>Ip: </td><td>{$serverInfo->response->ip_addr}</td></tr>
                    <tr><td class='breadcrumb'>Cpu: </td><td>{$serverInfo->response->cpu}</td></tr>
                    <tr><td class='breadcrumb'>Ram: </td><td>{$serverInfo->response->ram}</td></tr>
                    <tr><td class='breadcrumb'>Hard disks: </td><td>{$serverInfo->response->hdd}</td></tr>
                    <tr><td class='breadcrumb'>Operating system: </td><td>{$serverInfo->response->os}</td></tr>
                    <tr><td class='breadcrumb'>Location: </td><td>{$serverInfo->response->location}</td></tr>
                    <tr><td class='breadcrumb'>Ips: </td><td>{$serverInfo->response->ips}</td></tr>
                    <tr><td class='breadcrumb'>Status: </td><td>{$serverInfo->response->status}</td></tr>
                    <tr><td class='breadcrumb'>Bandwidth </td><td>{$serverInfo->response->bandwidth}</td></tr>
                    <tr><td class='breadcrumb'>Max ips: </td><td>{$serverInfo->response->max_ip}</td></tr>
                    <tr><td class='breadcrumb'>Next due date </td><td>{$serverInfo->response->next_due_date}</td></tr>
                    <tr><td class='breadcrumb'>Billing cycle: </td><td>{$serverInfo->response->billing_cycle}</td></tr>
                    <tr><td class='breadcrumb'>Recurring amount: </td><td>{$serverInfo->response->recurring_amount}</td></tr>
                    <tr><td class='breadcrumb'>Cancel reason: </td><td>{$serverInfo->response->cancel_reason}</td></tr>
                    <tr><td class='breadcrumb'>Cancel type: </td><td>{$serverInfo->response->cancel_type}</td></tr>
                </table>
            </div>
        </div>";
