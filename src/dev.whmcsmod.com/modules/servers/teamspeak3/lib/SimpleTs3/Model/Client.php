<?php

// @ioncube.dk https://auth.whmcsmod.com/hash.php -> "de7b786ff0f1daec23fef1296a905f7d70054fc7df4f5e5f77d23be3e07ee39813771e345b9e76042e2d15b3ee56b61948e1d39b72432037752197bd3d762bc3"

namespace SimpleTs3\Model;

class Client {

    protected $client_unique_identifier;
    protected $client_nickname;
    protected $client_version;
    protected $client_platform;
    protected $client_input_muted;
    protected $client_output_muted;
    protected $client_input_hardware;
    protected $client_output_hardware;
    protected $client_default_channel;
    protected $client_login_name;
    protected $client_database_id;
    protected $client_channel_group_id;
    protected $client_server_groups;
    protected $client_created;
    protected $client_lastconnected;
    protected $client_totalconnections;
    protected $client_away;
    protected $client_away_message;
    protected $client_type;
    protected $client_flag_avatar;
    protected $client_talk_power;
    protected $client_talk_request;
    protected $client_talk_request_msg;
    protected $client_is_talker;
    protected $client_month_bytes_downloaded;
    protected $client_month_bytes_uploaded;
    protected $client_total_bytes_downloaded;
    protected $client_total_bytes_uploaded;
    protected $client_is_priority_speaker;
    protected $client_unread_messages;
    protected $client_nickname_phonetic;
    protected $client_description;
    protected $client_needed_serverquery_view_power;
    protected $connection_filetransfer_bandwidth_sent;
    protected $connection_filetransfer_bandwidth_received;
    protected $connection_packets_sent_total;
    protected $connection_packets_received_total;
    protected $connection_bytes_sent_total;
    protected $connection_bytes_received_total;
    protected $connection_bandwidth_sent_last_second_total;
    protected $connection_bandwidth_reveived_last_second_total;
    protected $connection_bandwidth_sent_last_minute_total;
    protected $connection_bandwidth_received_last_minute_total;
    protected $connection_client_ip;
    protected $client_is_channel_commander;
    protected $client_icon_id;
    protected $client_country;

    public function __get( $property ) {
        return \SimpleTs3\Helpers\Strings::unescape( $this->$property );
    }

    public function __set( $property, $value ) {
        return \SimpleTs3\Helpers\Strings::escape( $this->$property = $value );
    }

}
