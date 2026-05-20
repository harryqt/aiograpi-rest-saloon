<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Data\Auth;

class UserData
{
    public function __construct(
        protected ?string $user_id = null,
        protected ?string $username = null,
        protected bool $use_cache = false,
    ) {

        if ($this->user_id === null && $this->username === null) {
            throw new \InvalidArgumentException(
                'Either user_id or username is required.'
            );
        }
    }
}
