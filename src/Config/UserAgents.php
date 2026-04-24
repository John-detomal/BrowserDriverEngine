<?php

namespace Browser\Config;

class UserAgents {
    public static function config() {
        return [
                'profiles' => [

                    [
                        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                        'headers' => [
                            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,image/apng,*/*;q=0.8',
                            'Accept-Language: en-US,en;q=0.9',
                            'Accept-Encoding: gzip, deflate, br',
                            'Connection: keep-alive',
                            'Upgrade-Insecure-Requests: 1',
                            'Sec-Fetch-Dest: document',
                            'Sec-Fetch-Mode: navigate',
                            'Sec-Fetch-Site: none',
                            'Sec-Fetch-User: ?1',
                            'Sec-CH-UA: "Chromium";v="122", "Google Chrome";v="122", "Not:A-Brand";v="99"',
                            'Sec-CH-UA-Mobile: ?0',
                            'Sec-CH-UA-Platform: "Windows"',
                        ]
                    ],

                    [
                        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/117.0.0.0 Safari/537.36',
                        'headers' => [
                            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                            'Accept-Language: en-US,en;q=0.9',
                            'Accept-Encoding: gzip, deflate, br',
                            'Connection: keep-alive',
                            'Upgrade-Insecure-Requests: 1',
                            'Sec-Fetch-Dest: document',
                            'Sec-Fetch-Mode: navigate',
                            'Sec-Fetch-Site: none',
                            'Sec-Fetch-User: ?1',
                        ]
                    ],

                    [
                        'user_agent' => 'Mozilla/5.0 (Linux; Android 13; Pixel 7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Mobile Safari/537.36',
                        'headers' => [
                            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8',
                            'Accept-Language: en-US,en;q=0.9',
                            'Accept-Encoding: gzip, deflate, br',
                            'Connection: keep-alive',
                            'Upgrade-Insecure-Requests: 1',
                            'Sec-Fetch-Dest: document',
                            'Sec-Fetch-Mode: navigate',
                            'Sec-Fetch-Site: none',
                            'Sec-Fetch-User: ?1',
                            'Sec-CH-UA-Mobile: ?1',
                            'Sec-CH-UA-Platform: "Android"',
                        ]
                    ],

                    [
                        'user_agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1',
                        'headers' => [
                            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                            'Accept-Language: en-us',
                            'Accept-Encoding: gzip, deflate, br',
                            'Connection: keep-alive',
                        ]
                    ],

                    [
                        'user_agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 14_0_0) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Safari/605.1.15',
                        'headers' => [
                            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                            'Accept-Language: en-us',
                            'Accept-Encoding: gzip, deflate, br',
                            'Connection: keep-alive',
                        ]
                    ],

                    [
                        'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:122.0) Gecko/20100101 Firefox/122.0',
                        'headers' => [
                            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                            'Accept-Language: en-US,en;q=0.5',
                            'Accept-Encoding: gzip, deflate, br',
                            'Connection: keep-alive',
                        ]
                    ],

                    [
                        'user_agent' => 'Mozilla/5.0 (X11; Ubuntu; Linux x86_64; rv:117.0) Gecko/20100101 Firefox/117.0',
                        'headers' => [
                            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                            'Accept-Language: en-US,en;q=0.5',
                            'Accept-Encoding: gzip, deflate, br',
                            'Connection: keep-alive',
                        ]
                    ],
                ]
            ];

    }
}