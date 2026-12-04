<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

if (!class_exists('RedsysAPIWs')) {
    class RedsysAPIWs
    {
        /******  Array de DatosEntrada ******/
    public $vars_pay = array();

    /******  Set parameter ******/
    public function setParameter($key, $value)
    {
        $this->vars_pay[$key] = $value;
    }

    /******  Get parameter ******/
    public function getParameter($key)
    {
        return $this->vars_pay[$key];
    }

    //////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////
    ////////////					FUNCIONES AUXILIARES:							  ////////////
    //////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////

    /******  3DES Function  ******/
    public function encrypt_3DES($data, $key)
    {
        $iv = "\0\0\0\0\0\0\0\0";
        $data_padded = $data;
        if (strlen($data_padded) % 8) {
            $data_padded = str_pad($data_padded, strlen($data_padded) + 8 - strlen($data_padded) % 8, "\0");
        }
        return openssl_encrypt($data_padded, "DES-EDE3-CBC", $key, OPENSSL_RAW_DATA | OPENSSL_NO_PADDING, $iv);
    }

    /******  Base64 Functions  ******/
    public function base64_url_encode($input)
    {
        return strtr(base64_encode($input), '+/', '-_');
    }
        public function encodeBase64($data)
        {
            $data = base64_encode($data);

            return $data;
        }
        public function base64_url_decode($input)
        {
            return base64_decode(strtr($input, '-_', '+/'));
        }
        public function decodeBase64($data)
        {
            $data = base64_decode($data);

            return $data;
        }

    /******  MAC Function ******/
    public function mac256($ent, $key)
    {
        $res = hash_hmac('sha256', $ent, $key, true); //(PHP 5 >= 5.1.2)
        return $res;
    }

    //////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////
    ////////////	   FUNCIONES PARA LA GENERACIÓN DE LA PETICIÓN DE PAGO:			  ////////////
    //////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////

    /******  Obtener Número de pedido ******/
    public function getOrder($datos)
    {
        $posPedidoIni = strrpos($datos, '<DS_MERCHANT_ORDER>');
        $tamPedidoIni = strlen('<DS_MERCHANT_ORDER>');
        $posPedidoFin = strrpos($datos, '</DS_MERCHANT_ORDER>');

        return substr($datos, $posPedidoIni + $tamPedidoIni, $posPedidoFin - ($posPedidoIni + $tamPedidoIni));
    }
        public function createMerchantSignatureHostToHost($key, $ent)
        {
            // Se decodifica la clave Base64
        $key = $this->decodeBase64($key);
        // Se diversifica la clave con el Número de Pedido
        $key = $this->encrypt_3DES($this->getOrder($ent), $key);
        // MAC256 del parámetro Ds_MerchantParameters
        $res = $this->mac256($ent, $key);
        // Se codifican los datos Base64
        return $this->encodeBase64($res);
        }

    //////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////
    //////////// FUNCIONES PARA LA RECEPCIÓN DE DATOS DE PAGO (Respuesta HOST to HOST) ///////////
    //////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////

    public function createMerchantSignatureResponseHostToHost($key, $datos, $numPedido)
    {
        // Se decodifica la clave Base64
        $key = $this->decodeBase64($key);
        // Se diversifica la clave con el Número de Pedido
        $key = $this->encrypt_3DES($numPedido, $key);
        // MAC256 del parámetro Ds_Parameters que envía Redsys
        $res = $this->mac256($datos, $key);
        // Se codifican los datos Base64
        return $this->encodeBase64($res);
    }
    }
}

if (!class_exists('RedsysAPI')) {
    class RedsysAPI
    {
        public $vars_pay = array();

        public function setParameter($key, $value)
        {
            $this->vars_pay[$key] = $value;
        }

        public function getParameter($key)
        {
            return $this->vars_pay[$key];
        }

        public function encrypt_3DES($data, $key)
        {
            $iv = "\0\0\0\0\0\0\0\0";
            $data_padded = $data;
            if (strlen($data_padded) % 8) {
                $data_padded = str_pad($data_padded, strlen($data_padded) + 8 - strlen($data_padded) % 8, "\0");
            }
            return openssl_encrypt($data_padded, "DES-EDE3-CBC", $key, OPENSSL_RAW_DATA | OPENSSL_NO_PADDING, $iv);
        }

        public function base64_url_encode($input)
        {
            return strtr(base64_encode($input), '+/', '-_');
        }
        public function encodeBase64($data)
        {
            $data = base64_encode($data);

            return $data;
        }
        public function base64_url_decode($input)
        {
            return base64_decode(strtr($input, '-_', '+/'));
        }
        public function decodeBase64($data)
        {
            $data = base64_decode($data);

            return $data;
        }

        public function mac256($ent, $key)
        {
            $res = hash_hmac('sha256', $ent, $key, true);

            return $res;
        }

        public function getOrder()
        {
            $numPedido = '';
            if (empty($this->vars_pay['DS_MERCHANT_ORDER'])) {
                $numPedido = $this->vars_pay['Ds_Merchant_Order'];
            } else {
                $numPedido = $this->vars_pay['DS_MERCHANT_ORDER'];
            }

            return $numPedido;
        }

        public function arrayToJson()
        {
            $json = json_encode($this->vars_pay);

            return $json;
        }
        public function createMerchantParameters()
        {
            $json = $this->arrayToJson();

            return $this->encodeBase64($json);
        }
        public function createMerchantSignature($key)
        {
            $key = $this->decodeBase64($key);
            $ent = $this->createMerchantParameters();
            $key = $this->encrypt_3DES($this->getOrder(), $key);
            $res = $this->mac256($ent, $key);
            
            return $this->encodeBase64($res);
        }

        public function getOrderNotif()
        {
            $numPedido = '';
            if (empty($this->vars_pay['Ds_Order'])) {
                $numPedido = $this->vars_pay['DS_ORDER'];
            } else {
                $numPedido = $this->vars_pay['Ds_Order'];
            }

            return $numPedido;
        }

        public function stringToArray($datosDecod)
        {
            $this->vars_pay = json_decode($datosDecod, true);
        }
        public function decodeMerchantParameters($datos)
        {
            $decodec = $this->base64_url_decode($datos);

            return $decodec;
        }
        public function createMerchantSignatureNotif($key, $datos)
        {
            $key = $this->decodeBase64($key);
            $decodec = $this->base64_url_decode($datos);
            $this->stringToArray($decodec);
            $key = $this->encrypt_3DES($this->getOrderNotif(), $key);
            $res = $this->mac256($datos, $key);

            return $this->base64_url_encode($res);
        }
    }
}

$GATEWAYMODULE = array(
    'sermepaname' => 'sermepa',
    'sermepavisiblename' => 'Pasarela caixa',
    'sermepatype' => 'Invoices',
);

function sermepa_config($params)
{
    $configarray = array(
     'FriendlyName' => array('Type' => 'System', 'Value' => 'Sermepa'),
     'coname' => array('FriendlyName' => 'Nombre comercio', 'Type' => 'text', 'Size' => '50'),
     'cocod' => array('FriendlyName' => 'Código comercio', 'Type' => 'text', 'Size' => '50'),
     'terminal' => array('FriendlyName' => 'Terminal', 'Type' => 'text', 'Size' => '5'),
     'coin' => array('FriendlyName' => 'Moneda', 'Type' => 'text', 'Size' => '10'),
     'sharedkey' => array('FriendlyName' => 'Clave comercio', 'Type' => 'text', 'Size' => '30'),
     'buttontext' => array('FriendlyName' => 'Texto botón', 'Type' => 'text', 'Size' => '30', 'Value' => 'Pagar ahora'),
     'buttonCss' => array('FriendlyName' => 'CSS bot&oacute;n pago', 'Type' => 'textarea'),
     'comision' => array('FriendlyName' => 'Activar comisi&oacute;n cliente', 'Type' => 'yesno'),
     'comision_value' => array('FriendlyName' => 'Porcentaje comisi&oacute;n', 'Type' => 'text', 'Size' => '30', 'Value' => '1.5'),
     'invoiceComision' => array('FriendlyName' => 'Mostrar comisi&oacute;n en factura', 'Type' => 'yesno'),
     'feeCss' => array('FriendlyName' => 'CSS aviso comisi&oacute;n', 'Type' => 'textarea'),
     'secured' => array('FriendlyName' => 'Usar SSL en notificaciones', 'Type' => 'yesno'),
     'url' => array('FriendlyName' => 'Url', 'Type' => 'dropdown', 'Options' => 'redsys.es,sermepa.es'),
     'returnUrl' => array('FriendlyName' => 'Url de retorno', 'Type' => 'text','Default' =>  $params['systemurl'] . '/cart.php?a=complete'),
     'testmode' => array('FriendlyName' => 'Entorno de pruebas', 'Type' => 'yesno'),
     'iupay' => array('FriendlyName' => 'Activar iupay', 'Type' => 'yesno'),
     'licensekey' => array('FriendlyName' => 'Licencia módulo', 'Type' => 'text', 'Size' => '30'),
      
    );

    return $configarray;
}

function sermepa_link($params)
{
    $sermepa = new RedsysAPI();
    $gatewayConame = $params['coname'];
    $gatewayCocod = $params['cocod'];
    $gatewayTerminal = $params['terminal'];
    $gatewayCoin = $params['coin'];
    if ($params['secured']) {
        $callbackUrl = str_replace('http:', 'https:', trim( $params['systemurl'],'/') . '/modules/gateways/callback/sermepa.php');
    } else {
        $callbackUrl = str_replace('https:', 'http:', trim( $params['systemurl'],'/') . '/modules/gateways/callback/sermepa.php');
    }
    if (isset($params['comision']) && $params['comision']) {
        $comision = str_replace(',', '.', $params['comision_value']);
    } else {
        $comision = false;
    }
    $okUrl = $params['returnUrl'];
    $koUrl = trim( $params['systemurl'],'/') . '/clientarea.php?action=invoices';
    
    $gatewayKey = $params['sharedkey'];
    $gatewayButtonText = $params['buttontext'];
    $results = sermepa_check_license($params['licensekey']);
    if ($results != 1) {
        return '<strong>'.$results.'</strong>';
    }
    $invoiceid = $params['invoiceid'];
    $description = $params['description'];
    if (!$comision) {
        $amount = $params['amount'] * 100;
    } else {
        $amount = round(($params['amount'] + ($params['amount'] * ($comision / 100))), 2) * 100;
    }

    // System Variables
    $companyname = $params['companyname'];
    $systemurl = $params['systemurl'];
    $currency = $params['currency'];

    if ($params['testmode'] == 'on') {
        $url_tpvv = 'https://sis-t.'.$params['url'].':25443/sis/realizarPago';
    } else {
        $url_tpvv = 'https://sis.'.$params['url'].'/sis/realizarPago';
    }
    if (strlen($invoiceid) == 1) {
        $invoiceid = '000'.$invoiceid;
    }
    if (strlen($invoiceid) == 2) {
        $invoiceid = '00'.$invoiceid;
    }
    if (strlen($invoiceid) == 3) {
        $invoiceid = '0'.$invoiceid;
    }

    $order = $invoiceid.'-'.date('is');
    $transactionType = '0';
    $sumTotal = $amount;
    $merchantMethod = $params['iupay'] ? 'O' : 'C';
    $sermepa->setParameter('DS_MERCHANT_AMOUNT', (int) $amount);
    $sermepa->setParameter('DS_MERCHANT_ORDER', strval($order));
    $sermepa->setParameter('DS_MERCHANT_MERCHANTCODE', $gatewayCocod);
    $sermepa->setParameter('DS_MERCHANT_CURRENCY', $gatewayCoin);
    $sermepa->setParameter('DS_MERCHANT_TRANSACTIONTYPE', $transactionType);
    $sermepa->setParameter('DS_MERCHANT_TERMINAL', $gatewayTerminal);
    $sermepa->setParameter('DS_MERCHANT_MERCHANTURL', $callbackUrl);
    $sermepa->setParameter('DS_MERCHANT_URLOK', $okUrl);
    $sermepa->setParameter('DS_MERCHANT_URLKO', $koUrl);
    $sermepa->setParameter('Ds_Merchant_PayMethods', $merchantMethod);
    $version = 'HMAC_SHA256_V1';
    $kc = $params['sharedkey'];
    $request = '';
    $css = $params['buttonCss'];
    if ($params['invoiceComision']) {
        $commisionMessage = "</br><div style='{$params['feeCss']}'>Una comisi&oacute;n del  {$params['comision_value']}% ser&aacute; aplicada en la transacci&oacute;n</div>";
    } else {
        $commisionMessage = '';
    }

    $params = $sermepa->createMerchantParameters();
    $signature = $sermepa->createMerchantSignature($kc);
    $code = "<form name='frm' action='$url_tpvv' method='POST' target='_self'>
                     <input type='hidden' name='Ds_SignatureVersion' value='$version'/>
                     <input type='hidden' name='Ds_MerchantParameters' value='$params'/>
                     <input type='hidden' name='Ds_Signature' value='$signature'/>
                     <input type='submit' value='{$gatewayButtonText}' style='{$css}'/>
                 </form>";
    if ($commisionMessage) {
        $code .= $commisionMessage;
    }

    return $code;
}

function sermepa_refund($vars)
{
    $url = 'https://sis.redsys.es/sis/services/SerClsWSEntrada?wsdl';
    $amount = $vars['amount'] * 100;

    $xml = "<DATOSENTRADA>
<DS_MERCHANT_AMOUNT>{$amount}</DS_MERCHANT_AMOUNT>
<DS_MERCHANT_ORDER>{$vars['transid']}</DS_MERCHANT_ORDER>
<DS_MERCHANT_MERCHANTCODE>{$vars['cocod']}</DS_MERCHANT_MERCHANTCODE>
<DS_MERCHANT_CURRENCY>{$vars['coin']}</DS_MERCHANT_CURRENCY>
<DS_MERCHANT_TRANSACTIONTYPE>3</DS_MERCHANT_TRANSACTIONTYPE>
<DS_MERCHANT_TERMINAL>{$vars['terminal']}</DS_MERCHANT_TERMINAL>
</DATOSENTRADA>";
    $client = new RedsysAPIWs();
    $clave = $vars['sharedkey'];
    $signature = $client->createMerchantSignatureHostToHost($clave, $xml);

    $xml = '<REQUEST>'.$xml."<DS_SIGNATUREVERSION>HMAC_SHA256_V1</DS_SIGNATUREVERSION><DS_SIGNATURE>{$signature}</DS_SIGNATURE></REQUEST>";
    $client = new SoapClient($url);
    $response = $client->trataPeticion(array('datoEntrada' => $xml));
    if (isset($response->trataPeticionReturn)) {
        $xmlRetorno = new SimpleXMLElement($response->trataPeticionReturn);
        if (isset($xmlRetorno->OPERACION->Ds_Response)) {
            $respuesta = (int) $xmlRetorno->OPERACION->Ds_Response;
                return array(
                    'status' => 'success',
                    'rawdata' => $response->trataPeticionReturn,
                    'transid' => time(),
                );
        }else{
                return array(
                    'status' => 'declined',
                    'rawdata' => $response->trataPeticionReturn,
                );
            }
    }
}

    function sermepa_check_license($licensekey, $localkey = '')
    {
        $whmcsurl = 'https://cp.whmcsmod.com/';
        $licensing_secret_key = 'estafil0c0c0'; // Unique value, should match what is set in the product configuration for MD5 Hash Verification
    $check_token = time().md5(mt_rand(1000000000, 9999999999).$licensekey);
        $checkdate = date('Ymd'); // Current date
    $usersip = isset($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : $_SERVER['LOCAL_ADDR'];
        $localkeydays = 30; // How long the local key is valid for in between remote checks
    $allowcheckfaildays = 5; // How many days to allow after local key expiry before blocking access if connection cannot be made
    $localkeyvalid = false;
        if ($localkey) {
            $localkey = str_replace("\n", '', $localkey); // Remove the line breaks
        $localdata = substr($localkey, 0, strlen($localkey) - 32); // Extract License Data
        $md5hash = substr($localkey, strlen($localkey) - 32); // Extract MD5 Hash
        if ($md5hash == md5($localdata.$licensing_secret_key)) {
            $localdata = strrev($localdata); // Reverse the string
            $md5hash = substr($localdata, 0, 32); // Extract MD5 Hash
            $localdata = substr($localdata, 32); // Extract License Data
            $localdata = base64_decode($localdata);
            $localkeyresults = unserialize($localdata);
            $originalcheckdate = $localkeyresults['checkdate'];
            if ($md5hash == md5($originalcheckdate.$licensing_secret_key)) {
                $localexpiry = date('Ymd', mktime(0, 0, 0, date('m'), date('d') - $localkeydays, date('Y')));
                if ($originalcheckdate > $localexpiry) {
                    $localkeyvalid = true;
                    $results = $localkeyresults;
                    $validdomains = explode(',', $results['validdomain']);
                    if (!in_array($_SERVER['SERVER_NAME'], $validdomains)) {
                        $localkeyvalid = false;
                        $localkeyresults['status'] = 'Invalid';
                        $results = array();
                    }
                    $validips = explode(',', $results['validip']);
                    if (!in_array($usersip, $validips)) {
                        $localkeyvalid = false;
                        $localkeyresults['status'] = 'Invalid';
                        $results = array();
                    }
                    if ($results['validdirectory'] != dirname(__FILE__)) {
                        $localkeyvalid = false;
                        $localkeyresults['status'] = 'Invalid';
                        $results = array();
                    }
                }
            }
        }
        }
        if (!$localkeyvalid) {
            $postfields['licensekey'] = $licensekey;
            $postfields['domain'] = $_SERVER['SERVER_NAME'];
            $postfields['ip'] = $usersip;
            $postfields['dir'] = dirname(__FILE__);
            if ($check_token) {
                $postfields['check_token'] = $check_token;
            }
            if (function_exists('curl_exec')) {
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $whmcsurl.'modules/servers/licensing/verify.php');
                curl_setopt($ch, CURLOPT_POST, 1);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $postfields);
                curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                $data = curl_exec($ch);
                curl_close($ch);
            } else {
                $fp = fsockopen($whmcsurl, 80, $errno, $errstr, 5);
                if ($fp) {
                    $querystring = '';
                    foreach ($postfields as $k => $v) {
                        $querystring .= "$k=".urlencode($v).'&';
                    }
                    $header = 'POST '.$whmcsurl."modules/servers/licensing/verify.php HTTP/1.0\r\n";
                    $header .= 'Host: '.$whmcsurl."\r\n";
                    $header .= "Content-type: application/x-www-form-urlencoded\r\n";
                    $header .= 'Content-length: '.@strlen($querystring)."\r\n";
                    $header .= "Connection: close\r\n\r\n";
                    $header .= $querystring;
                    $data = '';
                    @stream_set_timeout($fp, 20);
                    @fputs($fp, $header);
                    $status = @socket_get_status($fp);
                    while (!@feof($fp) && $status) {
                        $data .= @fgets($fp, 1024);
                        $status = @socket_get_status($fp);
                    }
                    @fclose($fp);
                }
            }
            if (!$data) {
                $localexpiry = date('Ymd', mktime(0, 0, 0, date('m'), date('d') - ($localkeydays + $allowcheckfaildays), date('Y')));
                if ($originalcheckdate > $localexpiry) {
                    $results = $localkeyresults;
                } else {
                    $results['status'] = 'Invalid';
                    $results['description'] = 'Remote Check Failed';
                    $result = 'ERROR: LICENSE SERVER CONNECTION PROBLEM';

                    return $result;
                }
            } else {
                preg_match_all('/<(.*?)>([^<]+)<\/\\1>/i', $data, $matches);
                $results = array();
                foreach ($matches[1] as $k => $v) {
                    $results[$v] = $matches[2][$k];
                }
            }
            if ($results['md5hash']) {
                if ($results['md5hash'] != md5($licensing_secret_key.$check_token)) {
                    $results['status'] = 'Invalid';
                    $results['description'] = 'MD5 Checksum Verification Failed';

                    return $results;
                }
            }
            if ($results['status'] == 'Active') {
                $results['checkdate'] = $checkdate;
                $data_encoded = serialize($results);
                $data_encoded = base64_encode($data_encoded);
                $data_encoded = md5($checkdate.$licensing_secret_key).$data_encoded;
                $data_encoded = strrev($data_encoded);
                $data_encoded = $data_encoded.md5($data_encoded.$licensing_secret_key);
                $data_encoded = wordwrap($data_encoded, 80, "\n", true);
                $results['localkey'] = $data_encoded;
            }
            $results['remotecheck'] = true;
        }
        unset($postfields, $data, $matches, $whmcsurl, $licensing_secret_key, $checkdate, $usersip, $localkeydays, $allowcheckfaildays, $md5hash);

        if ($results['status'] == 'Invalid') {
            // Show Invalid Message
    $result = 'ERROR: INVALID MODULE LICENSE';
        } elseif ($results['status'] == 'Expired') {
            // Show Expired Message
    $result = 'ERROR: EXPIRED LICENSE';
        } elseif ($results['status'] == 'Suspended') {
            // Show Suspended Message
    $result = 'ERROR: SUSPENDED LICENSE';
        } elseif ($results['h1'] == 'Not Found') {
            // Show Suspended Message
    $result = 'ERROR: LICENSE SERVER CONNECTION PROBLEM';
        } else {
            $result = 1;
        }

        return $result;
    }
