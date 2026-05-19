<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi;

use Harryqt\Aiograpi\Connector\AiograpiConnector;
use Harryqt\Aiograpi\Resources\AuthResource;
use Harryqt\Aiograpi\Resources\UserResource;

class Aiograpi
{
    protected AiograpiConnector $connector;

    public function __construct(
        string $baseUrl,
    ) {
        $this->connector = new AiograpiConnector($baseUrl);
    }

    public function auth(): AuthResource
    {
        return new AuthResource($this->connector);
    }

    public function users(): UserResource
    {
        return new UserResource($this->connector);
    }
}
