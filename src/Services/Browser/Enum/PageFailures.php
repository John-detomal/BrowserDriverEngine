<?php

namespace Browser\Services\Browser\Enum;

enum PageFailures: string
{
    case Success                = 'success';
    case Failed                 = 'failed';
    case InvalidStatusCode      = 'invalid_status_code';
    case NetworkError           = 'network_error';
    case ServerError            = 'server_error';
    case Blocked                = 'blocked';
    case RateLimited            = 'rate_limited';
    case CaptchaDetected        = 'captcha_detected';
    case CloudFlareBypassFailed = 'cloudflare_bypass_failed';
    case EmptyContent           = 'empty_content';
}
