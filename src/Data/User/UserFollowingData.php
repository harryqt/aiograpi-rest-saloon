<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Data\Auth;

class UserFollowingData
{
    public function __construct(
        protected string $user_id,
        protected ?int $amount = null,
        protected ?string $cursor = null,
    ) {}
}
