<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get user profile by user id or username
 */
class GetUserRequest extends BaseRequest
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

    public function resolveEndpoint(): string
    {
        return '/user';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
