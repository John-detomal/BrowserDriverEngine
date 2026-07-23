<?php

namespace Browser\Services\Browser\Utils;

use Browser\Services\Browser\Enum\PageFailures;

class StatusCodeResponse
{
    private const INVALID_STATUS_CODE = [0, 403, 404];

    public static function isValidResponse(string $html, int $status): PageFailures
    {
        return match (true) {
            self::checkInvalidStatusCode($status)    => PageFailures::InvalidStatusCode,
            self::checkServerError($status)          => PageFailures::ServerError,
            self::checkRateLimited($status)          => PageFailures::RateLimited,
            self::checkBlockedContent($html)         => PageFailures::Blocked,
            self::checkCaptchaDetected($html)        => PageFailures::CaptchaDetected,
            self::checkCloudFlareBypassFailed($html) => PageFailures::CloudFlareBypassFailed,
            self::checkBrokenHtml($html)             => PageFailures::EmptyContent,
            default                                  => PageFailures::Success,
        };
    }

    public static function checkInvalidStatusCode(int $status): bool
    {
        return in_array($status, self::INVALID_STATUS_CODE);
    }

    public static function checkServerError(int $status): bool
    {
        return $status >= 500;
    }

    public static function checkBlockedContent(string $html): bool
    {
        return str_contains($html, 'Access Denied') || str_contains($html, 'Request blocked');
    }

    public static function checkRateLimited(int $status): bool
    {
        return $status === 429;
    }

    public static function checkCaptchaDetected(string $html): bool
    {
        return str_contains($html, 'captcha');
    }

    public static function checkCloudFlareBypassFailed(string $html): bool
    {
        return str_contains($html, 'Please wait...');
    }

    public static function checkBrokenHtml(string $html): bool
    {
        return strlen($html) < 500;
    }
}
