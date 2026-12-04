<?php

namespace WHMCS\Module\Addon\Chartmogul;

use Illuminate\Database\Capsule\Manager as Capsule;

class Log{

    public static function add( $data ){
        Capsule::table('mod_chartmogul_logs')->insert(['data' => serialize( $data ), 'created_at' => date('Y-m-d H:i:s')]);
    }

    public static function delete(){
        Capsule::table('mod_chartmogul_logs')->delete();
    }

    public static function getAll($limit=100){
        $logs = Capsule::table('mod_chartmogul_logs')->orderBy('id', 'DESC')->limit($limit)->get();
        return $logs;
    }

}
