<?php

$html .= <<<EOF
<div class="row">
    <div class="col-md-9 pull-md-left">
        <h2>Statistics</h2>
        <div class="row">
            <div class="col-sm-4">
                <div class="panel panel-default panel-accent-green panel-info">
                    <div class="panel-heading">
                        <h3 class="panel-title">Data source</h3>
                    </div>
                    <div class="panel-body license-count">
<strong>{$vars['dataSource']['name']}</strong>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="panel panel-default panel-accent-green {$panelClass}">
                    <div class="panel-heading">
                        <h3 class="panel-title">Chartmogul customers</h3>
                    </div>
                    <div class="panel-body license-count">
                        <strong>{$chartmogulCustomers}</strong>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="panel panel-default panel-accent-green panel-info">
                    <div class="panel-heading">
                        <h3 class="panel-title">Whmcs customers</h3>
                    </div>
                    <div class="panel-body license-count">
                        <strong>{$whmcsCustomers}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
EOF;
