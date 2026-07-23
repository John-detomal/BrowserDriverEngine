<?php

namespace Browser\Services\Browser\Driver\Abstract;

use Browser\Services\Browser\Driver\Dto\DriverResponse;

interface  Driver
{
    public function fetch(string $url): DriverResponse;
}
