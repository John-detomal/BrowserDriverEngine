<?php

use Browser\Services\Browser\BrowserService;

class Test
{
    public function handle()
    {

        $options = [
            'settings' => [
                'browser' => 'curl' // chrome|spatie|http|puppeteer
            ]
        ];

        $proxies = [
            [
                'ip' => '',
                'port' => '',
            ]
        ];

        // $browser = (new BrowserService($options))->proxies($proxies); with proxies

        $browser = (new BrowserService($options))->proxies($proxies);
        $browser->openPage('https://example.com/');

        //output 

        // [
        // 'content' => 'html render value',
        // 'status_code' => 'status code (200|404|500|0),
        // 'retries' => 'no of retry'
        // 'process_start_time' => 'startime',
        // 'process_end_time' => 'end time each request'
        // 'message' => 'sucess|error|server error'
        // 'reason' => 'cause of failure'
        // ]
    }
}
