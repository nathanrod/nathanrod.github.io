<?php

if( !function_exists('whmcsDecodeKey') ){
    function whmcsDecodeKey(){
        return "__WHMCSMOD_OK__";
    }
}
// @ioncube.dk whmcsDecodeKey() -> "__WHMCSMOD_OK__"

class Onlinenet_Transport{

protected function sendCall( $http_method, $endpoint, $get = array(), $post = array() ) {
        if ( !empty( $get ) ) {
            $endpoint .= '?' . http_build_query( $get );
        }
        $call = curl_init();
        curl_setopt( $call, CURLOPT_URL, Onlinenet_Server::URL . $endpoint );
        curl_setopt( $call, CURLOPT_HTTPHEADER, array( 'Authorization: Bearer ' . $this->apiKey, 'X-Pretty-JSON: 1' ) );
        curl_setopt( $call, CURLOPT_RETURNTRANSFER, true );

        if ( $http_method == 'POST' ) {
            curl_setopt( $call, CURLOPT_POST, true );
            curl_setopt( $call, CURLOPT_POSTFIELDS, http_build_query( $post ) );
        }
        $request = curl_exec( $call );
        //var_dump(Onlinenet_Server::URL . $endpoint,  $this->apiKey, $post, $request);
        return $request;
    }


}
