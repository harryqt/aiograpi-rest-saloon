<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\Auth;

use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Login by username and password with 2FA
 */
class PostAuthLogin extends BaseRequest implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected string $username,
        protected string $password,
        protected ?string $verification_code = null,
        protected ?string $proxy = null,
        protected ?string $locale = null,
        protected ?string $timezone = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/auth/login';
    }

    protected function defaultBody(): array
    {
        return $this->getConstructorParams();
    }
}
