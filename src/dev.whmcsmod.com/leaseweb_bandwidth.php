<?php

error_reporting(E_ERROR);

 class Request
 {
     protected $apiUrl = 'https://api.leaseweb.com/';
     protected $apiKey;
     protected function apiCall($command="", $params = array(), $format = 'application/json', $method = 'get')
     {
         $url = $this->apiUrl.'/'.$command;
         $this->ch = curl_init($url);
         curl_setopt($this->ch, CURLOPT_SSL_VERIFYPEER, 0);
         curl_setopt($this->ch, CURLOPT_TIMEOUT, 120);
         curl_setopt($this->ch, CURLOPT_RETURNTRANSFER, 1);
         curl_setopt($this->ch, CURLOPT_ENCODING, '');
         curl_setopt($this->ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
         $headers = array();
         switch ($method) {
             case 'post':
                 curl_setopt($this->ch, CURLOPT_POST, 1);
                 $headers[] = "content-type: application/json";
                 curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'POST');
                 curl_setopt($this->ch, CURLOPT_POSTFIELDS, json_encode($params));
                 break;
             case 'put':
                 curl_setopt($this->ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                 curl_setopt($this->ch, CURLOPT_POSTFIELDS, http_build_query($params));
                 break;
         }
         $headers[] = 'Accept: '.$format;
         $headers[] = 'X-Lsw-Auth: '.$this->apiKey;
         curl_setopt($this->ch, CURLOPT_HTTPHEADER, $headers);
         $request = curl_exec($this->ch);
         //var_dump($request);
         if ($format == 'application/json') {
             return json_decode($request);
         } else {
            return $request;
        }
     }

     public function setAuth($apiKey)
     {
         $this->apiKey = $apiKey;
     }
 }


class BareMetal extends Request{
    public function __construct(){
    }
    public function getServerList($offset=0,$limit){
        $command = "bareMetals/v2/servers?offset={$offset}&limit={$limit}";
        return $this->apiCall($command);
    }

    public function getSwitchPort($sid){
        $command = "bareMetals/v2/servers/{$sid}/networkInterfaces";
        return $this->apiCall($command);
    }

    public function getDataTraffic( $serverId, $dateFrom,$dateTo,$granularity='DAY' ){
        $command = "bareMetals/v2/servers/{$serverId}/metrics/datatraffic?from={$dateFrom}&to={$dateTo}&aggregation=SUM&granularity=DAY";
        return $this->apiCall($command);
    }

    public function getBandwidth( $serverId, $dateFrom,$dateTo,$granularity='DAY' ){
         $command = "bareMetals/v2/servers/{$serverId}/metrics/bandwidth?from={$dateFrom}&to={$dateTo}&aggregation=95TH";
         return $this->apiCall($command);
    }


}
if( !isset( $argv[1] ) ){
    $outputPath = "./";
}else{
    $outputPath = $argv[1];
}


$apiKey = [
  "DBEC3A4B-87CC-4A48-A2A0-6CB5A861CEAB"
];


$serverIds = ["85757","628890","10925712"];

$csv = "Server Id,Location,Server Reference,Server Main Ip,Bandwidth Current Month(in+out),Bandwidth Current Month(in),Bandwidth Current Month(out),Total 95th\n";

$reportdata = [];

$client = new BareMetal();

echo "Starting report at " . date('d-m-Y h:i:s') . "\n";

foreach($apiKey as $v){
$client->setAuth($v);
$serverList = [];

$servers = $client->getServerList(0,1);

$serverAmount = $servers->_metadata->totalCount;

$pages = $serverAmount / 50;

if( $pages < 1 ){
    $pages = 1;
}

for( $offset = 0;$offset < $serverAmount;$offset += 50){
    
    $servers = $client->getServerList($offset,50);
    $serverList = array_merge($serverList,$servers->servers);
}



foreach($serverList as $server){
    $serverId = $server->id;
    if( !in_array($serverId, $serverIds)){
        continue;
    }
    $serverReference = $server->contract->reference;
    $serverMainIp = $server->networkInterfaces->public->ip;
    $previousMonhtDays = date("t", mktime(0,0,0, date("n") - 1));
    $from =  date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-m-01")));
    $previousMonhtDays = date("t", mktime(0,0,0, date("n") - 1));
    $to = date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-" . date('m')  . "-" . $previousMonhtDays)));
    $lastFrom =  date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-m-01")));
    $lastTo = date("Y-m-d\TH:i:s.000\Z", strtotime(date("Y-" . date('m')  . "-" . $previousMonhtDays)));
    $lastMonthFrom =  date("Y-m-d\TH:i:s.000\Z", strtotime('-1 month',  strtotime($lastFrom)) );
    $lastMonthTo =  date("Y-m-d\T23:59:00.000\Z", strtotime('-1 month',  strtotime($lastTo)) );
    $percentilCurrentMonth = $client->getBandwidth($serverId, $from, $to);
    $bandwidthCurrentMonth = $client->getDataTraffic($serverId, $from, $to);
    //var_dump( $percentilCurrentMonth->metrics->PUBLIC->values[0]->value);die();
    $upload = 0;
    $download = 0;
    foreach($bandwidthCurrentMonth->metrics->UP_PUBLIC->values as $metric){
        $upload += $metric->value;
    }
    foreach($bandwidthCurrentMonth->metrics->DOWN_PUBLIC->values as $metric){
        $download += $metric->value;
    }



    $bdUsedCurrent = ( $download + $upload ) / 1000000000000;
    $bdUsedCurrent = round($bdUsedCurrent,2);
    $bdCurrentMonthIn = round($upload /  1000000000000,2);
    $bdCurrentMonthOut = round($download /  1000000000000 ,2);
    $percentil95Current = round( $percentilCurrentMonth->metrics->PUBLIC->values[0]->value /  1000000, 2);
    $bandwidthLastMonth = $client->getDataTraffic($serverId, $lastMonthFrom,$lastMonthTo);
    $upload = 0;
    $download = 0;
    foreach($bandwidthLastMonth->metrics->UP_PUBLIC->values as $metric){
        $upload += $metric->value;
    }
    foreach($bandwidthLastMonth->metrics->DOWN_PUBLIC->values as $metric){
        $download += $metric->value;
    }    
    $bdUsedLast = ( $download + $upload  ) / 1000000000000;   
    $bdUsedLast = round($bdUsedLast,2);

    $reportdata[] = [
        $serverId,
        $server->location->site,
        $serverReference,
        $serverMainIp,
        $bdUsedCurrent,
        $bdCurrentMonthIn,
        $bdCurrentMonthOut,
        $percentil95Current

    ];
}

}

foreach($reportdata as $r){
    $csv .= "{$r[0]},{$r[1]},{$r[2]},{$r[3]},{$r[4]},{$r[5]},{$r[6]},{$r[7]}\n";

}

$filename = 'leaseweb_bandwidth_' . date('d_m_Y_h_i') . '.csv';
$handle = fopen($outputPath . "/" . $filename, 'a');
fwrite($handle, $csv);


echo "\nEnded report at " . date('d-m-Y h:i:s') . "\n";

