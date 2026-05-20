<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Resources;

use Harryqt\Aiograpi\Connector\AiograpiConnector;
use Harryqt\Aiograpi\Data\Auth\LoginBySessionIdData;
use Harryqt\Aiograpi\Data\Auth\LoginData;
use Harryqt\Aiograpi\Requests\Auth\LoginBySessionIdRequest;
use Harryqt\Aiograpi\Requests\Auth\LoginRequest;

class AuthResource
{
    public function __construct(
        protected AiograpiConnector $connector,
    ) {}

    public function login(LoginData $data)
    {
        return $this->connector
            ->send(new LoginRequest($data))
            ->json();
    }

    public function loginBySessionId(LoginBySessionIdData $data)
    {
        return $this->connector
            ->send(new LoginBySessionIdRequest($data))
            ->json();
    }
}
