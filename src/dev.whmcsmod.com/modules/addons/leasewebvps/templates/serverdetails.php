<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

$html .= "
    <div class='alert alert-info' role='alert'>{$vars['_lang']['server_details_description']}</div>
        <div>
            <div id='general'>
                <table class='table table-striped table-bordered table-condensed'>
                    <tr><td class='breadcrumb'>Type: </td><td>{$serverInfo["pack"]}</td></tr>
                    <tr><td class='breadcrumb'>Start date: </td><td>" . $serverInfo["contract"]["startsAt"] . "</td></tr>
                    <tr><td class='breadcrumb'>End date: </td><td> {$serverInfo["contract"]["endsAt"]}</Ttd></tr>
                    <tr><td class='breadcrumb'>Cpus: </td><td>{$serverInfo["resources"]["cpu"]["value"]}</td></tr>
                    <tr><td class='breadcrumb'>Memory: </td><td>{$serverInfo["resources"]["memory"]["value"]} {$serverInfo["resources"]["memory"]["unit"]} </td></tr>
                </table>
            </div>
        </div>";

