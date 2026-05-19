<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get user profile by user id or username
 */
class GetUser extends BaseRequest
{
    public function __construct(
        protected ?string $user_id = null,
        protected ?string $username = null,
        protected ?bool $use_cache = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/user';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
