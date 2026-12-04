<?php

 defined('DS') ? null : define('DS', DIRECTORY_SEPARATOR);
 
 function ChartmogulAutoLoad($className) {
     if (strpos($className, 'Chartmogul') === false) {
         return;
     }
     $parts = explode('\\', $className);
     $filename = __DIR__ . DS . 'lib' . DS . ltrim(str_replace('\\', '/', end($parts)), '/') . '.php';
     if (file_exists($filename)) {
         require $filename;
         return true;

     }
     return false;
 }

