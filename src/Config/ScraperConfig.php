<?php

namespace Browser\Config;

class  ScraperConfig {
    public static function config(){
        $basePath = "/tmp/Browser/";
        return [
            'file_cache' => "$basePath/cache",
            'cookies' => "$basePath/cookies",
        ];
    }
}


    
