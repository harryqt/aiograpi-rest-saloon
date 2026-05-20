<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Data\Auth\UserFollowingData;
use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get a page of user's following
 */
class GetUserFollowingRequest extends BaseRequest
{
    public function __construct(
        protected UserFollowingData $data
    ) {}

    public function resolveEndpoint(): string
    {
        return '/user/following';
    }

    public function defaultQuery(): array
    {
        return $this->payload($this->data);
    }
}
