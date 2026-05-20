<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\Auth;

use Harryqt\Aiograpi\Data\Auth\LoginData;
use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Login by username and password with 2FA
 */
class LoginRequest extends BaseRequest implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected LoginData $data
    ) {}

    public function resolveEndpoint(): string
    {
        return '/auth/login';
    }

    protected function defaultBody(): array
    {
        return $this->payload($this->data);
    }
}
