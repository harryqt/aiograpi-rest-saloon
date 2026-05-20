<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\User;

use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasFormBody;

/**
 * Follow a user
 */
class UserFollowRequest extends BaseRequest implements HasBody
{
    use HasFormBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $user_id,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/user/follow';
    }

    protected function defaultBody(): array
    {
        return $this->getConstructorParams();
    }
}
