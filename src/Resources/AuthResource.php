<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Resources;

use Harryqt\Aiograpi\Connector\AiograpiConnector;
use Harryqt\Aiograpi\Requests\Auth\LoginBySessionIdRequest;
use Harryqt\Aiograpi\Requests\Auth\LoginRequest;

class AuthResource
{
    public function __construct(
        protected AiograpiConnector $connector,
    ) {}

    public function login(
        string $username,
        string $password,
    ) {
        return $this->connector
            ->send(new LoginRequest(
                $username,
                $password,
            ))
            ->json();
    }

    public function loginBySessionId(
        string $sessionId,
    ) {
        return $this->connector
            ->send(new LoginBySessionIdRequest(
                $sessionId,
            ))
            ->json();
    }
}
