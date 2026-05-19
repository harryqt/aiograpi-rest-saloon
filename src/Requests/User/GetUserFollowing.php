<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get a page of user's following
 */
class GetUserFollowing extends BaseRequest
{
    public function resolveEndpoint(): string
    {
        return '/user/following';
    }

    public function __construct(
        protected string $userId,
        protected ?int $amount = null,
        protected ?string $cursor = null,
    ) {}

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
