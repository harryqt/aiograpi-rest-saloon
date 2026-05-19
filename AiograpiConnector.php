<?php

declare(strict_types=1);

use Saloon\Http\Connector;

class AiograpiConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return 'http://127.0.0.1:8000';
    }
}
