<?php

namespace Browser\Services\Browser\Enum;

enum BrowserDriver: string
{
    case Curl = 'Curl';
    case Http = 'Http';
    case Spatie = 'Spatie';
    case Puppeteer = 'Puppeteer';
    case Chrome = 'Chrome';
}
