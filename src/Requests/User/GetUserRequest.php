<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Data\Auth\UserData;
use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get user profile by user id or username
 */
class GetUserRequest extends BaseRequest
{
    public function __construct(
        protected UserData $data
    ) {}

    public function resolveEndpoint(): string
    {
        return '/user';
    }

    public function defaultQuery(): array
    {
        return $this->payload($this->data);
    }
}
