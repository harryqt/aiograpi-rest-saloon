<?php

declare(strict_types=1);

use Saloon\Http\Connector;
use Saloon\Traits\Plugins\AcceptsJson;

class AiograpiConnector extends Connector
{
    use AcceptsJson;

    public function resolveBaseUrl(): string
    {
        return 'http://127.0.0.1:8000';
    }
}
