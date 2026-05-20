<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\PaginationPlugin\Contracts\Paginatable;

/**
 * Get a page of user's following
 */
class GetUserFollowingRequest extends BaseRequest implements Paginatable
{
    public function __construct(
        protected string $user_id,
        protected ?int $amount = null,
        protected ?string $cursor = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/user/following';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
