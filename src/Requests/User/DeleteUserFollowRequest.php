<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\Enums\Method;

/**
 * Unfollow a user
 */
class DeleteUserFollowRequest extends BaseRequest
{
    protected Method $method = Method::DELETE;

    public function __construct(
        protected string $user_id,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/user/follow';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
