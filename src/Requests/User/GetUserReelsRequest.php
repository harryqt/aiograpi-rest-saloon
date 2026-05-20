<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\PaginationPlugin\Contracts\Paginatable;

/**
 * Get a user's Reels page with the next pagination cursor
 */
class GetUserReelsRequest extends BaseRequest implements Paginatable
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
        return '/user/reels';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
