<script type='text/javascript' src='modules/servers/wmleaseweb/js/app.js'></script>
<div class="tab-pane" id="reinstall">
    <ol class="breadcrumb">
        <li>
            <a href="clientarea.php?action=productdetails&id={$serviceid}">{$lang.breadcrumb.home}</a>
        </li>
        <li class="active">
            <a href="clientarea.php?action=productdetails&modop=custom&id={$serviceid}&a=reinstall">{$lang.breadcrumb.reinstall}</a>
        </li>
    </ol>
    <div class="alert alert-danger">{$lang.reinstall.description}</div>
    <form action="clientarea.php?action=productdetails" method="post">
        <div role="tabpanel" id="settings" class="active tab-pane">
            <div class="form-group">
                <label for="settings-hostname">{$lang.reinstall.hostname}</label>
                <input type="text" id="settings-hostname" placeholder="localhost.localdomain" class="form-control" name="hostname">
            </div>
            <div class="form-group">
                <label for="settings-timezone">{$lang.reinstall.timezone}</label>
                <select id="settings-timezone" class="form-control" name="timezone">
                    <optgroup label="Africa">
                        <option value="Africa/Abidjan">Abidjan (UTC+0)</option>
                        <option value="Africa/Accra">Accra(UTC+0)</option>
                        <option value="Africa/Addis_Ababa">Addis Ababa (UTC+3)</option>
                        <option value="Africa/Algiers">Algiers (UTC+1)</option>
                        <option value="Africa/Asmara">Asmara (UTC+3)</option>
                        <option value="Africa/Bamako">Bamako (UTC+0)</option>
                        <option value="Africa/Bangui">Bangui (UTC+1)</option>
                        <option value="Africa/Banjul">Banjul (UTC+0)</option>
                        <option value="Africa/Bissau">Bissau (UTC+0)</option>
                        <option value="Africa/Blantyre">Blantyre (UTC+2)</option>
                        <option value="Africa/Brazzaville">Brazzaville (UTC+1)</option>
                        <option value="Africa/Bujumbura">Bujumbura (UTC+2)</option>
                        <option value="Africa/Cairo">Cairo (UTC+2)</option>
                        <option value="Africa/Casablanca">Casablanca (UTC+1)</option>
                        <option value="Africa/Ceuta">Ceuta (UTC+2)</option>
                        <option value="Africa/Conakry">Conakry (UTC+0)</option>
                        <option value="Africa/Dakar">Dakar (UTC+0)</option>
                        <option value="Africa/Dar_es_Salaam">Dar es Salaam (UTC+3)</option>
                        <option
                            value="Africa/Djibouti">Djibouti (UTC+3)</option>
                        <option value="Africa/Douala">Douala (UTC+1)</option>
                        <option value="Africa/El_Aaiun">El Aaiun (UTC+1)</option>
                        <option value="Africa/Freetown">Freetown (UTC+0)</option>
                        <option value="Africa/Gaborone">Gaborone (UTC+2)</option>
                        <option value="Africa/Harare">Harare (UTC+2)</option>
                        <option value="Africa/Johannesburg">Johannesburg (UTC+2)</option>
                        <option value="Africa/Juba">Juba (UTC+3)</option>
                        <option
                            value="Africa/Kampala">Kampala (UTC+3)</option>
                        <option value="Africa/Khartoum">Khartoum (UTC+2)</option>
                        <option value="Africa/Kigali">Kigali (UTC+2)</option>
                        <option value="Africa/Kinshasa">Kinshasa (UTC+1)</option>
                        <option value="Africa/Lagos">Lagos (UTC+1)</option>
                        <option value="Africa/Libreville">Libreville (UTC+1)</option>
                        <option value="Africa/Lome">Lome (UTC+0)</option>
                        <option value="Africa/Luanda">Luanda (UTC+1)</option>
                        <option
                            value="Africa/Lubumbashi">Lubumbashi (UTC+2)</option>
                        <option value="Africa/Lusaka">Lusaka (UTC+2)</option>
                        <option value="Africa/Malabo">Malabo (UTC+1)</option>
                        <option value="Africa/Maputo">Maputo (UTC+2)</option>
                        <option value="Africa/Maseru">Maseru (UTC+2)</option>
                        <option value="Africa/Mbabane">Mbabane (UTC+2)</option>
                        <option value="Africa/Mogadishu">Mogadishu (UTC+3)</option>
                        <option value="Africa/Monrovia">Monrovia (UTC+0)</option>
                        <option value="Africa/Nairobi">Nairobi
                            (UTC+3)
                        </option>
                        <option value="Africa/Ndjamena">Ndjamena (UTC+1)</option>
                        <option value="Africa/Niamey">Niamey (UTC+1)</option>
                        <option value="Africa/Nouakchott">Nouakchott (UTC+0)</option>
                        <option value="Africa/Ouagadougou">Ouagadougou (UTC+0)</option>
                        <option value="Africa/Porto-Novo">Porto-Novo (UTC+1)</option>
                        <option value="Africa/Sao_Tome">Sao Tome (UTC+0)</option>
                        <option value="Africa/Tripoli">Tripoli (UTC+2)</option>
                        <option value="Africa/Tunis">Tunis
                            (UTC+1)
                        </option>
                        <option value="Africa/Windhoek">Windhoek (UTC+2)</option>
                    </optgroup>
                    <optgroup label="America">
                        <option value="America/Adak">Adak (UTC-9)</option>
                        <option value="America/Anchorage">Anchorage (UTC-8)</option>
                        <option value="America/Anguilla">Anguilla (UTC-4)</option>
                        <option value="America/Antigua">Antigua (UTC-4)</option>
                        <option value="America/Araguaina">Araguaina (UTC-3)</option>
                        <option value="America/Argentina/Buenos_Aires">Buenos Aires (UTC-3)</option>
                        <option
                            value="America/Argentina/Catamarca">Catamarca (UTC-3)</option>
                        <option value="America/Argentina/Cordoba">Cordoba (UTC-3)</option>
                        <option value="America/Argentina/Jujuy">Jujuy (UTC-3)</option>
                        <option value="America/Argentina/La_Rioja">La Rioja (UTC-3)</option>
                        <option value="America/Argentina/Mendoza">Mendoza (UTC-3)</option>
                        <option value="America/Argentina/Rio_Gallegos">Rio Gallegos (UTC-3)</option>
                        <option value="America/Argentina/Salta">Salta (UTC-3)</option>
                        <option
                            value="America/Argentina/San_Juan">San Juan (UTC-3)</option>
                        <option value="America/Argentina/San_Luis">San Luis (UTC-3)</option>
                        <option value="America/Argentina/Tucuman">Tucuman (UTC-3)</option>
                        <option value="America/Argentina/Ushuaia">Ushuaia (UTC-3)</option>
                        <option value="America/Aruba">Aruba (UTC-4)</option>
                        <option value="America/Asuncion">Asuncion (UTC-4)</option>
                        <option value="America/Atikokan">Atikokan (UTC-5)</option>
                        <option value="America/Bahia">Bahia
                            (UTC-3)
                        </option>
                        <option value="America/Bahia_Banderas">Bahia Banderas (UTC-5)</option>
                        <option value="America/Barbados">Barbados (UTC-4)</option>
                        <option value="America/Belem">Belem (UTC-3)</option>
                        <option value="America/Belize">Belize (UTC-6)</option>
                        <option value="America/Blanc-Sablon">Blanc-Sablon (UTC-4)</option>
                        <option value="America/Boa_Vista">Boa Vista (UTC-4)</option>
                        <option value="America/Bogota">Bogota (UTC-5)</option>
                        <option value="America/Boise">Boise
                            (UTC-6)
                        </option>
                        <option value="America/Cambridge_Bay">Cambridge Bay (UTC-6)</option>
                        <option value="America/Campo_Grande">Campo Grande (UTC-4)</option>
                        <option value="America/Cancun">Cancun (UTC-5)</option>
                        <option value="America/Caracas">Caracas (UTC-4)</option>
                        <option value="America/Cayenne">Cayenne (UTC-3)</option>
                        <option value="America/Cayman">Cayman (UTC-5)</option>
                        <option value="America/Chicago">Chicago (UTC-5)</option>
                        <option value="America/Chihuahua">Chihuahua
                            (UTC-6)
                        </option>
                        <option value="America/Costa_Rica">Costa Rica (UTC-6)</option>
                        <option value="America/Creston">Creston (UTC-7)</option>
                        <option value="America/Cuiaba">Cuiaba (UTC-4)</option>
                        <option value="America/Curacao">Curacao (UTC-4)</option>
                        <option value="America/Danmarkshavn">Danmarkshavn (UTC+0)</option>
                        <option value="America/Dawson">Dawson (UTC-7)</option>
                        <option value="America/Dawson_Creek">Dawson Creek (UTC-7)</option>
                        <option value="America/Denver">Denver
                            (UTC-6)
                        </option>
                        <option value="America/Detroit">Detroit (UTC-4)</option>
                        <option value="America/Dominica">Dominica (UTC-4)</option>
                        <option value="America/Edmonton">Edmonton (UTC-6)</option>
                        <option value="America/Eirunepe">Eirunepe (UTC-5)</option>
                        <option value="America/El_Salvador">El Salvador (UTC-6)</option>
                        <option value="America/Fort_Nelson">Fort Nelson (UTC-7)</option>
                        <option value="America/Fortaleza">Fortaleza (UTC-3)</option>
                        <option
                            value="America/Glace_Bay">Glace Bay (UTC-3)</option>
                        <option value="America/Godthab">Godthab (UTC-2)</option>
                        <option value="America/Goose_Bay">Goose Bay (UTC-3)</option>
                        <option value="America/Grand_Turk">Grand Turk (UTC-4)</option>
                        <option value="America/Grenada">Grenada (UTC-4)</option>
                        <option value="America/Guadeloupe">Guadeloupe (UTC-4)</option>
                        <option value="America/Guatemala">Guatemala (UTC-6)</option>
                        <option value="America/Guayaquil">Guayaquil (UTC-5)</option>
                        <option
                            value="America/Guyana">Guyana (UTC-4)</option>
                        <option value="America/Halifax">Halifax (UTC-3)</option>
                        <option value="America/Havana">Havana (UTC-4)</option>
                        <option value="America/Hermosillo">Hermosillo (UTC-7)</option>
                        <option value="America/Indiana/Indianapolis">Indianapolis (UTC-4)</option>
                        <option value="America/Indiana/Knox">Knox (UTC-5)</option>
                        <option value="America/Indiana/Marengo">Marengo (UTC-4)</option>
                        <option value="America/Indiana/Petersburg">Petersburg
                            (UTC-4)
                        </option>
                        <option value="America/Indiana/Tell_City">Tell City (UTC-5)</option>
                        <option value="America/Indiana/Vevay">Vevay (UTC-4)</option>
                        <option value="America/Indiana/Vincennes">Vincennes (UTC-4)</option>
                        <option value="America/Indiana/Winamac">Winamac (UTC-4)</option>
                        <option value="America/Inuvik">Inuvik (UTC-6)</option>
                        <option value="America/Iqaluit">Iqaluit (UTC-4)</option>
                        <option value="America/Jamaica">Jamaica (UTC-5)</option>
                        <option value="America/Juneau">Juneau
                            (UTC-8)
                        </option>
                        <option value="America/Kentucky/Louisville">Louisville (UTC-4)</option>
                        <option value="America/Kentucky/Monticello">Monticello (UTC-4)</option>
                        <option value="America/Kralendijk">Kralendijk (UTC-4)</option>
                        <option value="America/La_Paz">La Paz (UTC-4)</option>
                        <option value="America/Lima">Lima (UTC-5)</option>
                        <option value="America/Los_Angeles">Los Angeles (UTC-7)</option>
                        <option value="America/Lower_Princes">Lower Princes (UTC-4)</option>
                        <option
                            value="America/Maceio">Maceio (UTC-3)</option>
                        <option value="America/Managua">Managua (UTC-6)</option>
                        <option value="America/Manaus">Manaus (UTC-4)</option>
                        <option value="America/Marigot">Marigot (UTC-4)</option>
                        <option value="America/Martinique">Martinique (UTC-4)</option>
                        <option value="America/Matamoros">Matamoros (UTC-5)</option>
                        <option value="America/Mazatlan">Mazatlan (UTC-6)</option>
                        <option value="America/Menominee">Menominee (UTC-5)</option>
                        <option
                            value="America/Merida">Merida (UTC-5)</option>
                        <option value="America/Metlakatla">Metlakatla (UTC-8)</option>
                        <option value="America/Mexico_City">Mexico City (UTC-5)</option>
                        <option value="America/Miquelon">Miquelon (UTC-2)</option>
                        <option value="America/Moncton">Moncton (UTC-3)</option>
                        <option value="America/Monterrey">Monterrey (UTC-5)</option>
                        <option value="America/Montevideo">Montevideo (UTC-3)</option>
                        <option value="America/Montserrat">Montserrat (UTC-4)</option>
                        <option
                            value="America/Nassau">Nassau (UTC-4)</option>
                        <option value="America/New_York">New York (UTC-4)</option>
                        <option value="America/Nipigon">Nipigon (UTC-4)</option>
                        <option value="America/Nome">Nome (UTC-8)</option>
                        <option value="America/Noronha">Noronha (UTC-2)</option>
                        <option value="America/North_Dakota/Beulah">Beulah (UTC-5)</option>
                        <option value="America/North_Dakota/Center">Center (UTC-5)</option>
                        <option value="America/North_Dakota/New_Salem">New Salem (UTC-5)</option>
                        <option value="America/Ojinaga">Ojinaga (UTC-6)</option>
                        <option value="America/Panama">Panama (UTC-5)</option>
                        <option value="America/Pangnirtung">Pangnirtung (UTC-4)</option>
                        <option value="America/Paramaribo">Paramaribo (UTC-3)</option>
                        <option value="America/Phoenix">Phoenix (UTC-7)</option>
                        <option value="America/Port-au-Prince">Port-au-Prince (UTC-4)</option>
                        <option value="America/Port_of_Spain">Port of Spain (UTC-4)</option>
                        <option value="America/Porto_Velho">Porto Velho
                            (UTC-4)
                        </option>
                        <option value="America/Puerto_Rico">Puerto Rico (UTC-4)</option>
                        <option value="America/Punta_Arenas">Punta Arenas (UTC-3)</option>
                        <option value="America/Rainy_River">Rainy River (UTC-5)</option>
                        <option value="America/Rankin_Inlet">Rankin Inlet (UTC-5)</option>
                        <option value="America/Recife">Recife (UTC-3)</option>
                        <option value="America/Regina">Regina (UTC-6)</option>
                        <option value="America/Resolute">Resolute (UTC-5)</option>
                        <option
                            value="America/Rio_Branco">Rio Branco (UTC-5)</option>
                        <option value="America/Santarem">Santarem (UTC-3)</option>
                        <option value="America/Santiago">Santiago (UTC-3)</option>
                        <option value="America/Santo_Domingo">Santo Domingo (UTC-4)</option>
                        <option value="America/Sao_Paulo">Sao Paulo (UTC-3)</option>
                        <option value="America/Scoresbysund">Scoresbysund (UTC+0)</option>
                        <option value="America/Sitka">Sitka (UTC-8)</option>
                        <option value="America/St_Barthelemy">St Barthelemy
                            (UTC-4)
                        </option>
                        <option value="America/St_Johns">St Johns (UTC-2.5)</option>
                        <option value="America/St_Kitts">St Kitts (UTC-4)</option>
                        <option value="America/St_Lucia">St Lucia (UTC-4)</option>
                        <option value="America/St_Thomas">St Thomas (UTC-4)</option>
                        <option value="America/St_Vincent">St Vincent (UTC-4)</option>
                        <option value="America/Swift_Current">Swift Current (UTC-6)</option>
                        <option value="America/Tegucigalpa">Tegucigalpa (UTC-6)</option>
                        <option
                            value="America/Thule">Thule (UTC-3)</option>
                        <option value="America/Thunder_Bay">Thunder Bay (UTC-4)</option>
                        <option value="America/Tijuana">Tijuana (UTC-7)</option>
                        <option value="America/Toronto">Toronto (UTC-4)</option>
                        <option value="America/Tortola">Tortola (UTC-4)</option>
                        <option value="America/Vancouver">Vancouver (UTC-7)</option>
                        <option value="America/Whitehorse">Whitehorse (UTC-7)</option>
                        <option value="America/Winnipeg">Winnipeg (UTC-5)</option>
                        <option
                            value="America/Yakutat">Yakutat (UTC-8)</option>
                        <option value="America/Yellowknife">Yellowknife (UTC-6)</option>
                    </optgroup>
                    <optgroup label="Antarctica">
                        <option value="Antarctica/Casey">Casey (UTC+11)</option>
                        <option value="Antarctica/Davis">Davis (UTC+7)</option>
                        <option value="Antarctica/DumontDUrville">DumontDUrville (UTC+10)</option>
                        <option value="Antarctica/Macquarie">Macquarie (UTC+11)</option>
                        <option value="Antarctica/Mawson">Mawson (UTC+5)</option>
                        <option
                            value="Antarctica/McMurdo">McMurdo (UTC+12)</option>
                        <option value="Antarctica/Palmer">Palmer (UTC-3)</option>
                        <option value="Antarctica/Rothera">Rothera (UTC-3)</option>
                        <option value="Antarctica/Syowa">Syowa (UTC+3)</option>
                        <option value="Antarctica/Troll">Troll (UTC+2)</option>
                        <option value="Antarctica/Vostok">Vostok (UTC+6)</option>
                    </optgroup>
                    <optgroup label="Arctic">
                        <option value="Arctic/Longyearbyen">Longyearbyen (UTC+2)</option>
                    </optgroup>
                    <optgroup
                        label="Asia">
                        <option value="Asia/Aden">Aden (UTC+3)</option>
                        <option value="Asia/Almaty">Almaty (UTC+6)</option>
                        <option value="Asia/Amman">Amman (UTC+3)</option>
                        <option value="Asia/Anadyr">Anadyr (UTC+12)</option>
                        <option value="Asia/Aqtau">Aqtau (UTC+5)</option>
                        <option value="Asia/Aqtobe">Aqtobe (UTC+5)</option>
                        <option value="Asia/Ashgabat">Ashgabat (UTC+5)</option>
                        <option value="Asia/Atyrau">Atyrau (UTC+5)</option>
                        <option value="Asia/Baghdad">Baghdad (UTC+3)</option>
                        <option
                            value="Asia/Bahrain">Bahrain (UTC+3)</option>
                        <option value="Asia/Baku">Baku (UTC+4)</option>
                        <option value="Asia/Bangkok">Bangkok (UTC+7)</option>
                        <option value="Asia/Barnaul">Barnaul (UTC+7)</option>
                        <option value="Asia/Beirut">Beirut (UTC+3)</option>
                        <option value="Asia/Bishkek">Bishkek (UTC+6)</option>
                        <option value="Asia/Brunei">Brunei (UTC+8)</option>
                        <option value="Asia/Chita">Chita (UTC+9)</option>
                        <option value="Asia/Choibalsan">Choibalsan (UTC+8)</option>
                        <option
                            value="Asia/Colombo">Colombo (UTC+5.5)</option>
                        <option value="Asia/Damascus">Damascus (UTC+3)</option>
                        <option value="Asia/Dhaka">Dhaka (UTC+6)</option>
                        <option value="Asia/Dili">Dili (UTC+9)</option>
                        <option value="Asia/Dubai">Dubai (UTC+4)</option>
                        <option value="Asia/Dushanbe">Dushanbe (UTC+5)</option>
                        <option value="Asia/Famagusta">Famagusta (UTC+3)</option>
                        <option value="Asia/Gaza">Gaza (UTC+3)</option>
                        <option value="Asia/Hebron">Hebron (UTC+3)</option>
                        <option
                            value="Asia/Ho_Chi_Minh">Ho Chi Minh (UTC+7)</option>
                        <option value="Asia/Hong_Kong">Hong Kong (UTC+8)</option>
                        <option value="Asia/Hovd">Hovd (UTC+7)</option>
                        <option value="Asia/Irkutsk">Irkutsk (UTC+8)</option>
                        <option value="Asia/Jakarta">Jakarta (UTC+7)</option>
                        <option value="Asia/Jayapura">Jayapura (UTC+9)</option>
                        <option value="Asia/Jerusalem">Jerusalem (UTC+3)</option>
                        <option value="Asia/Kabul">Kabul (UTC+4.5)</option>
                        <option value="Asia/Kamchatka">Kamchatka
                            (UTC+12)
                        </option>
                        <option value="Asia/Karachi">Karachi (UTC+5)</option>
                        <option value="Asia/Kathmandu">Kathmandu (UTC+5.75)</option>
                        <option value="Asia/Khandyga">Khandyga (UTC+9)</option>
                        <option value="Asia/Kolkata">Kolkata (UTC+5.5)</option>
                        <option value="Asia/Krasnoyarsk">Krasnoyarsk (UTC+7)</option>
                        <option value="Asia/Kuala_Lumpur">Kuala Lumpur (UTC+8)</option>
                        <option value="Asia/Kuching">Kuching (UTC+8)</option>
                        <option value="Asia/Kuwait">Kuwait
                            (UTC+3)
                        </option>
                        <option value="Asia/Macau">Macau (UTC+8)</option>
                        <option value="Asia/Magadan">Magadan (UTC+11)</option>
                        <option value="Asia/Makassar">Makassar (UTC+8)</option>
                        <option value="Asia/Manila">Manila (UTC+8)</option>
                        <option value="Asia/Muscat">Muscat (UTC+4)</option>
                        <option value="Asia/Nicosia">Nicosia (UTC+3)</option>
                        <option value="Asia/Novokuznetsk">Novokuznetsk (UTC+7)</option>
                        <option value="Asia/Novosibirsk">Novosibirsk (UTC+7)</option>
                        <option
                            value="Asia/Omsk">Omsk (UTC+6)</option>
                        <option value="Asia/Oral">Oral (UTC+5)</option>
                        <option value="Asia/Phnom_Penh">Phnom Penh (UTC+7)</option>
                        <option value="Asia/Pontianak">Pontianak (UTC+7)</option>
                        <option value="Asia/Pyongyang">Pyongyang (UTC+8.5)</option>
                        <option value="Asia/Qatar">Qatar (UTC+3)</option>
                        <option value="Asia/Qyzylorda">Qyzylorda (UTC+6)</option>
                        <option value="Asia/Riyadh">Riyadh (UTC+3)</option>
                        <option value="Asia/Sakhalin">Sakhalin
                            (UTC+11)
                        </option>
                        <option value="Asia/Samarkand">Samarkand (UTC+5)</option>
                        <option value="Asia/Seoul">Seoul (UTC+9)</option>
                        <option value="Asia/Shanghai">Shanghai (UTC+8)</option>
                        <option value="Asia/Singapore">Singapore (UTC+8)</option>
                        <option value="Asia/Srednekolymsk">Srednekolymsk (UTC+11)</option>
                        <option value="Asia/Taipei">Taipei (UTC+8)</option>
                        <option value="Asia/Tashkent">Tashkent (UTC+5)</option>
                        <option value="Asia/Tbilisi">Tbilisi (UTC+4)</option>
                        <option
                            value="Asia/Tehran">Tehran (UTC+4.5)</option>
                        <option value="Asia/Thimphu">Thimphu (UTC+6)</option>
                        <option value="Asia/Tokyo">Tokyo (UTC+9)</option>
                        <option value="Asia/Tomsk">Tomsk (UTC+7)</option>
                        <option value="Asia/Ulaanbaatar">Ulaanbaatar (UTC+8)</option>
                        <option value="Asia/Urumqi">Urumqi (UTC+6)</option>
                        <option value="Asia/Ust-Nera">Ust-Nera (UTC+10)</option>
                        <option value="Asia/Vientiane">Vientiane (UTC+7)</option>
                        <option value="Asia/Vladivostok">Vladivostok
                            (UTC+10)
                        </option>
                        <option value="Asia/Yakutsk">Yakutsk (UTC+9)</option>
                        <option value="Asia/Yangon">Yangon (UTC+6.5)</option>
                        <option value="Asia/Yekaterinburg">Yekaterinburg (UTC+5)</option>
                        <option value="Asia/Yerevan">Yerevan (UTC+4)</option>
                    </optgroup>
                    <optgroup label="Atlantic">
                        <option value="Atlantic/Azores">Azores (UTC+0)</option>
                        <option value="Atlantic/Bermuda">Bermuda (UTC-3)</option>
                        <option value="Atlantic/Canary">Canary (UTC+1)</option>
                        <option
                            value="Atlantic/Cape_Verde">Cape Verde (UTC-1)</option>
                        <option value="Atlantic/Faroe">Faroe (UTC+1)</option>
                        <option value="Atlantic/Madeira">Madeira (UTC+1)</option>
                        <option value="Atlantic/Reykjavik">Reykjavik (UTC+0)</option>
                        <option value="Atlantic/South_Georgia">South Georgia (UTC-2)</option>
                        <option value="Atlantic/St_Helena">St Helena (UTC+0)</option>
                        <option value="Atlantic/Stanley">Stanley (UTC-3)</option>
                    </optgroup>
                    <optgroup label="Australia">
                        <option
                            value="Australia/Adelaide">Adelaide (UTC+9.5)</option>
                        <option value="Australia/Brisbane">Brisbane (UTC+10)</option>
                        <option value="Australia/Broken_Hill">Broken Hill (UTC+9.5)</option>
                        <option value="Australia/Currie">Currie (UTC+10)</option>
                        <option value="Australia/Darwin">Darwin (UTC+9.5)</option>
                        <option value="Australia/Eucla">Eucla (UTC+8.75)</option>
                        <option value="Australia/Hobart">Hobart (UTC+10)</option>
                        <option value="Australia/Lindeman">Lindeman
                            (UTC+10)
                        </option>
                        <option value="Australia/Lord_Howe">Lord Howe (UTC+10.5)</option>
                        <option value="Australia/Melbourne">Melbourne (UTC+10)</option>
                        <option value="Australia/Perth">Perth (UTC+8)</option>
                        <option value="Australia/Sydney">Sydney (UTC+10)</option>
                    </optgroup>
                    <optgroup label="Europe">
                        <option value="Europe/Amsterdam">Amsterdam (UTC+2)</option>
                        <option value="Europe/Andorra">Andorra (UTC+2)</option>
                        <option value="Europe/Astrakhan">Astrakhan
                            (UTC+4)
                        </option>
                        <option value="Europe/Athens">Athens (UTC+3)</option>
                        <option value="Europe/Belgrade">Belgrade (UTC+2)</option>
                        <option value="Europe/Berlin">Berlin (UTC+2)</option>
                        <option value="Europe/Bratislava">Bratislava (UTC+2)</option>
                        <option value="Europe/Brussels">Brussels (UTC+2)</option>
                        <option value="Europe/Bucharest">Bucharest (UTC+3)</option>
                        <option value="Europe/Budapest">Budapest (UTC+2)</option>
                        <option value="Europe/Busingen">Busingen
                            (UTC+2)
                        </option>
                        <option value="Europe/Chisinau">Chisinau (UTC+3)</option>
                        <option value="Europe/Copenhagen">Copenhagen (UTC+2)</option>
                        <option value="Europe/Dublin">Dublin (UTC+1)</option>
                        <option value="Europe/Gibraltar">Gibraltar (UTC+2)</option>
                        <option value="Europe/Guernsey">Guernsey (UTC+1)</option>
                        <option value="Europe/Helsinki">Helsinki (UTC+3)</option>
                        <option value="Europe/Isle_of_Man">Isle of Man (UTC+1)</option>
                        <option value="Europe/Istanbul">Istanbul
                            (UTC+3)
                        </option>
                        <option value="Europe/Jersey">Jersey (UTC+1)</option>
                        <option value="Europe/Kaliningrad">Kaliningrad (UTC+2)</option>
                        <option value="Europe/Kiev">Kiev (UTC+3)</option>
                        <option value="Europe/Kirov">Kirov (UTC+3)</option>
                        <option value="Europe/Lisbon">Lisbon (UTC+1)</option>
                        <option value="Europe/Ljubljana">Ljubljana (UTC+2)</option>
                        <option value="Europe/London">London (UTC+1)</option>
                        <option value="Europe/Luxembourg">Luxembourg (UTC+2)</option>
                        <option
                            value="Europe/Madrid">Madrid (UTC+2)</option>
                        <option value="Europe/Malta">Malta (UTC+2)</option>
                        <option value="Europe/Mariehamn">Mariehamn (UTC+3)</option>
                        <option value="Europe/Minsk">Minsk (UTC+3)</option>
                        <option value="Europe/Monaco">Monaco (UTC+2)</option>
                        <option value="Europe/Moscow">Moscow (UTC+3)</option>
                        <option value="Europe/Oslo">Oslo (UTC+2)</option>
                        <option value="Europe/Paris">Paris (UTC+2)</option>
                        <option value="Europe/Podgorica">Podgorica (UTC+2)</option>
                        <option value="Europe/Prague">Prague (UTC+2)</option>
                        <option value="Europe/Riga">Riga (UTC+3)</option>
                        <option value="Europe/Rome">Rome (UTC+2)</option>
                        <option value="Europe/Samara">Samara (UTC+4)</option>
                        <option value="Europe/San_Marino">San Marino (UTC+2)</option>
                        <option value="Europe/Sarajevo">Sarajevo (UTC+2)</option>
                        <option value="Europe/Saratov">Saratov (UTC+4)</option>
                        <option value="Europe/Simferopol">Simferopol (UTC+3)</option>
                        <option
                            value="Europe/Skopje">Skopje (UTC+2)</option>
                        <option value="Europe/Sofia">Sofia (UTC+3)</option>
                        <option value="Europe/Stockholm">Stockholm (UTC+2)</option>
                        <option value="Europe/Tallinn">Tallinn (UTC+3)</option>
                        <option value="Europe/Tirane">Tirane (UTC+2)</option>
                        <option value="Europe/Ulyanovsk">Ulyanovsk (UTC+4)</option>
                        <option value="Europe/Uzhgorod">Uzhgorod (UTC+3)</option>
                        <option value="Europe/Vaduz">Vaduz (UTC+2)</option>
                        <option value="Europe/Vatican">Vatican
                            (UTC+2)
                        </option>
                        <option value="Europe/Vienna">Vienna (UTC+2)</option>
                        <option value="Europe/Vilnius">Vilnius (UTC+3)</option>
                        <option value="Europe/Volgograd">Volgograd (UTC+3)</option>
                        <option value="Europe/Warsaw">Warsaw (UTC+2)</option>
                        <option value="Europe/Zagreb">Zagreb (UTC+2)</option>
                        <option value="Europe/Zaporozhye">Zaporozhye (UTC+3)</option>
                        <option value="Europe/Zurich">Zurich (UTC+2)</option>
                    </optgroup>
                    <optgroup label="Indian">
                        <option
                            value="Indian/Antananarivo">Antananarivo (UTC+3)</option>
                        <option value="Indian/Chagos">Chagos (UTC+6)</option>
                        <option value="Indian/Christmas">Christmas (UTC+7)</option>
                        <option value="Indian/Cocos">Cocos (UTC+6.5)</option>
                        <option value="Indian/Comoro">Comoro (UTC+3)</option>
                        <option value="Indian/Kerguelen">Kerguelen (UTC+5)</option>
                        <option value="Indian/Mahe">Mahe (UTC+4)</option>
                        <option value="Indian/Maldives">Maldives (UTC+5)</option>
                        <option
                            value="Indian/Mauritius">Mauritius (UTC+4)</option>
                        <option value="Indian/Mayotte">Mayotte (UTC+3)</option>
                        <option value="Indian/Reunion">Reunion (UTC+4)</option>
                    </optgroup>
                    <optgroup label="Pacific">
                        <option value="Pacific/Apia">Apia (UTC+13)</option>
                        <option value="Pacific/Auckland">Auckland (UTC+12)</option>
                        <option value="Pacific/Bougainville">Bougainville (UTC+11)</option>
                        <option value="Pacific/Chatham">Chatham (UTC+12.75)</option>
                        <option value="Pacific/Chuuk">Chuuk
                            (UTC+10)
                        </option>
                        <option value="Pacific/Easter">Easter (UTC-5)</option>
                        <option value="Pacific/Efate">Efate (UTC+11)</option>
                        <option value="Pacific/Enderbury">Enderbury (UTC+13)</option>
                        <option value="Pacific/Fakaofo">Fakaofo (UTC+13)</option>
                        <option value="Pacific/Fiji">Fiji (UTC+12)</option>
                        <option value="Pacific/Funafuti">Funafuti (UTC+12)</option>
                        <option value="Pacific/Galapagos">Galapagos (UTC-6)</option>
                        <option value="Pacific/Gambier">Gambier (UTC-9)</option>
                        <option value="Pacific/Guadalcanal">Guadalcanal (UTC+11)</option>
                        <option value="Pacific/Guam">Guam (UTC+10)</option>
                        <option value="Pacific/Honolulu">Honolulu (UTC-10)</option>
                        <option value="Pacific/Kiritimati">Kiritimati (UTC+14)</option>
                        <option value="Pacific/Kosrae">Kosrae (UTC+11)</option>
                        <option value="Pacific/Kwajalein">Kwajalein (UTC+12)</option>
                        <option value="Pacific/Majuro">Majuro (UTC+12)</option>
                        <option value="Pacific/Marquesas">Marquesas (UTC-9.5)</option>
                        <option
                            value="Pacific/Midway">Midway (UTC-11)</option>
                        <option value="Pacific/Nauru">Nauru (UTC+12)</option>
                        <option value="Pacific/Niue">Niue (UTC-11)</option>
                        <option value="Pacific/Norfolk">Norfolk (UTC+11)</option>
                        <option value="Pacific/Noumea">Noumea (UTC+11)</option>
                        <option value="Pacific/Pago_Pago">Pago Pago (UTC-11)</option>
                        <option value="Pacific/Palau">Palau (UTC+9)</option>
                        <option value="Pacific/Pitcairn">Pitcairn (UTC-8)</option>
                        <option value="Pacific/Pohnpei">Pohnpei
                            (UTC+11)
                        </option>
                        <option value="Pacific/Port_Moresby">Port Moresby (UTC+10)</option>
                        <option value="Pacific/Rarotonga">Rarotonga (UTC-10)</option>
                        <option value="Pacific/Saipan">Saipan (UTC+10)</option>
                        <option value="Pacific/Tahiti">Tahiti (UTC-10)</option>
                        <option value="Pacific/Tarawa">Tarawa (UTC+12)</option>
                        <option value="Pacific/Tongatapu">Tongatapu (UTC+13)</option>
                        <option value="Pacific/Wake">Wake (UTC+12)</option>
                        <option
                            value="Pacific/Wallis">Wallis (UTC+12)</option>
                    </optgroup>
                    <option value="UTC">UTC</option>
                </select>
            </div>
            <div class="form-group">
                <label for="settings-ssh-key">{$lang.reinstall.ssh_keys}</label> 
                <div class="alert alert-info">
                    {$lang.reinstall.ssh_keys_description}
                </div>
                <textarea id="settings-ssh-key" class="form-control"  name="ssh-keys"></textarea>
            </div>
            <div class="form-group">
                <label for="settings-post-installation-script">{$lang.reinstall.install_scripts}</label> 
                <div class="alert alert-info">
                    {$lang.reinstall.install_scripts_description}
                </div>
                <textarea id="settings-post-installation-script" class="form-control" name="install-script"></textarea>
            </div>
        </div>
        <div class="form-group">
            <label>{$lang.reinstall.operating_system}</label>
            <select name="reinstallOs" class="form-control">
                {foreach from=$osList item=image}
                <option value="{$image.id}">{$image.name}</option>
                {/foreach}
            </select>
        </div>
        <div class="form-group">
            <label>{$lang.reinstall.software_raid}</label>
            <select name="raidlevel" class="form-control">
                <option value="-1">No RAID</option>
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="5">5</option>
                <option value="10">10</option>
            </select>
        </div>
        <div class="form-group">
            <label>{$lang.reinstall.partition_mode}</label>
            <select id="partitionMode" class="form-control" name="partition-mode">
                <option value="default">{$lang.reinstall.partition_default}</option>
                <option value="custom">{$lang.reinstall.partition_customize}</option>
            </select>
        </div>
        <div class="hidden" id="partitions-table" >
        <table class="table" id="partitions">
            <thead>
                <tr>
                    <td>{$lang.reinstall.mount_point}</td>
                    <td>{$lang.reinstall.type}</td>
                    <td>{$lang.reinstall.size} MB</td>
                    <td>{$lang.reinstall.bootable}</td>
                    <td></td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td width="28%"><input type="text" class="form-control" value="/boot" name="mount-point[]"></td>
                    <td width="28%">
                        <select class="form-control" name="partition-type[]">
                            <option>ext2</option>
                            <option>ext3</option>
                            <option selected>ext4</option>
                            <option>reiserfs</option>
                            <option>swap</option>
                            <option>ufs</option>
                            <option>ufs9</option>
                            <option>xfs</option>
                            <option>zfs</option>
                        </select>
                    </td>
                    <td width="28%">
                        <input type="text" class="form-control" value="500" name="partition-size[]" required>
                    </td>
                    <td width="8%">
                        <input type="radio" id="disk-partition-0" checked name="bootable[]">
                        <label for="disk-partition-0">&nbsp;</label>
                    </td>
                    <td width="8%"><a class="cursor-pointer pull-right">{$lang.remove}</a></td>
                </tr>
                <tr>
                    <td width="28%"><input type="text" class="form-control" name="mount-point[]"></td>
                    <td width="28%">
                        <select class="form-control" name="partition-type[]">
                            <option>ext2</option>
                            <option>ext3</option>
                            <option>ext4</option>
                            <option>reiserfs</option>
                            <option selected>swap</option>
                            <option>ufs</option>
                            <option>ufs9</option>
                            <option>xfs</option>
                            <option>zfs</option>
                        </select>
                    </td>
                    <td width="28%">
                        <input type="text" class="form-control" value="4096" name="partition-size[]" required>
                    </td>
                    <td width="8%">
                        <input type="radio" id="disk-partition-1" name="bootable[]">
                        <label for="disk-partition-1">&nbsp;</label>
                    </td>
                    <td width="8%">
                        <a class="cursor-pointer pull-right remove-button">{$lang.reinstall.remove}</a>
                    </td>
                </tr>
                <tr>
                    <td width="28%"><input type="text" class="form-control" value="/tmp" name="mount-point[]"></td>
                    <td width="28%">
                        <select class="form-control" name="partition-type[]">
                            <option>ext2</option>
                            <option>ext3</option>
                            <option selected>ext4</option>
                            <option>reiserfs</option>
                            <option>swap</option>
                            <option>ufs</option>
                            <option>ufs9</option>
                            <option>xfs</option>
                            <option>zfs</option>
                        </select>
                    </td>
                    <td width="28%">
                        <input type="text" class="form-control" value="4096" name="partition-size[]" required>
                    </td>
                    <td width="8%">
                        <input type="radio" id="disk-partition-2" name="bootable[]">
                        <label for="disk-partition-2">&nbsp;</label>
                    </td>
                    <td width="8%">
                        <a class="cursor-pointer pull-right remove-button">{$lang.reinstall.remove}</a>
                    </td>
                </tr>
                <tr>
                    <td width="28%">
                        <input type="text" class="form-control" value="/" name="mount-point[]">
                    </td>
                    <td width="28%">
                        <select class="form-control"  name="partition-type[]">
                            <option>ext2</option>
                            <option>ext3</option>
                            <option selected>ext4</option>
                            <option>reiserfs</option>
                            <option>swap</option>
                            <option>ufs</option>
                            <option>ufs9</option>
                            <option>xfs</option>
                            <option>zfs</option>
                        </select>
                    </td>
                    <td width="28%">
                        <input type="text" class="form-control" value="*"  name="partition-size[]" required>
                    </td>
                    <td width="8%">
                        <input type="radio" id="disk-partition-3" name="bootable[]">
                        <label for="disk-partition-3">&nbsp;</label>
                    </td>
                    <td width="8%">
                        <a class="cursor-pointer pull-right remove-button">{$lang.reinstall.remove}</a>
                    </td>
                </tr>
                    <tr class="hidden" id="empty-partition-row">
                                 <td width='28%'>
                                     <input type='text' class='form-control' value='' name="mount-point[]">
                                 </td>
                                 <td width='28%'>
                                     <select class='form-control'  name="partition-type[]">
                                         <option>ext2</option>
                                         <option>ext3</option>
                                         <option selected>ext4</option>
                                         <option>reiserfs</option>
                                         <option>swap</option>
                                         <option>ufs</option>
                                         <option>ufs9</option>
                                         <option>xfs</option>
                                         <option>zfs</option>
                                     </select>
                                 </td>
                                 <td width='28%'>
                                     <input type='text' class='form-control' value='' name="partition-size[]">
                                 </td>
                                 <td width='8%'>
                                     <input type='radio' id='disk-partition-3' name="bootable[]">
                                     <label for='disk-partition-3'>&nbsp;</label>
                                 </td>
                                 <td width='8%'>
                                     <a class='cursor-pointer pull-right remove-button'>{$lang.reinstall.remove}</a>
                                 </td>
                             </tr>

            </tbody>
        </table>
        <a class="cursor-pointer add-partition-button" style="float:right;">{$lang.reinstall.add_partition}</a>
        </div>
        <input type="hidden" name="id" value="{$serviceid}"/>
        <input type="hidden" name="modop" value="custom" />
        <input type="hidden" name="ma" value="reinstall" />
        </br><input type="submit" value="{$lang.reinstall.install}" class="btn btn-warning">
    </form>
</div>
