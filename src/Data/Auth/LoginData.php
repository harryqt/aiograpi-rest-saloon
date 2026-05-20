<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Data\Auth;

class LoginData
{
    public function __construct(
        public string $username,
        public string $password,
        public ?string $verification_code = null,
        public ?string $proxy = null,
        public ?string $locale = null,
        public ?string $timezone = null,
    ) {}
}
