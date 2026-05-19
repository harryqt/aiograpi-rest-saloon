<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get a user's Reels page with the next pagination cursor
 */
class GetUserReelsRequest extends BaseRequest
{
    public function __construct(
        protected ?string $user_id = null,
        protected ?string $username = null,
        protected ?int $amount = null,
        protected ?string $cursor = null,
    ) {
        if ($this->user_id === null && $this->username === null) {
            throw new \InvalidArgumentException(
                'Either user_id or username is required.'
            );
        }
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
