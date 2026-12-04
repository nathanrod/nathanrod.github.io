<?php

namespace WHMCS\Module\Addon\Chartmogul;

class Datasource{
    /*
     *  Finds Chartmogul datasource by id
     *  @param string $datasourceId Chartmogul datasource id
     *  @return string
     */
    public static function getById($datasourceId){
        $dataSources = \ChartMogul\DataSource::all();
        foreach ($dataSources as $dataSource) {
            if ($dataSource->name == $datasourceId) {
                return  $dataSource->uuid;
            }
        }
        return '';
    }

    public static function create($datasourceId){
        $dataSource = \ChartMogul\DataSource::create([
            'name' => $datasourceId,
            'system' => 'WHMCS'
        ]);
        return $dataSource->uuid;
    }

}

