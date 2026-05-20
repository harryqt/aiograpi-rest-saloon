<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\Auth;

use Harryqt\Aiograpi\Data\Auth\LoginBySessionIdData;
use Harryqt\Aiograpi\Requests\BaseRequest;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

/**
 * Login by sessionid
 */
class LoginBySessionIdRequest extends BaseRequest implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected LoginBySessionIdData $data
    ) {}

    public function resolveEndpoint(): string
    {
        return '/auth/login/by/sessionid';
    }

    protected function defaultBody(): array
    {
        return $this->payload($this->data);
    }
}
