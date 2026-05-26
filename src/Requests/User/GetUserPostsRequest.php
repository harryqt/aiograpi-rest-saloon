<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\PaginationPlugin\Contracts\Paginatable;

/**
 * Get a user's media page with the next pagination cursor
 */
class GetUserPostsRequest extends BaseRequest implements Paginatable
{
    public function __construct(
        protected ?string $user_id = null,
        protected ?string $username = null,
        protected ?int $amount = null,
        protected ?string $cursor = null,
    ) {
        $this->requireOneOf('user_id', 'username');
    }

    public function resolveEndpoint(): string
    {
        return '/user/posts';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
