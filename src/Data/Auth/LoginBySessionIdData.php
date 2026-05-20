<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Data\Auth;

class LoginBySessionIdData
{
    public function __construct(
        public string $sessionid,
        public ?string $proxy = null,
        public ?string $locale = null,
        public ?string $timezone = null,
    ) {}
}
