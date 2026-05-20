<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi;

use Saloon\Http\Connector;
use Saloon\Http\Request;
use Saloon\Http\Response;
use Saloon\PaginationPlugin\Contracts\HasPagination;
use Saloon\PaginationPlugin\CursorPaginator;
use Saloon\Traits\Plugins\AcceptsJson;

class AiograpiConnector extends Connector implements HasPagination
{
    use AcceptsJson;

    public function __construct(
        protected string $baseUrl,
        protected ?string $sessionId = null,
    ) {}

    public function resolveBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function paginate(Request $request): CursorPaginator
    {
        return new class(connector: $this, request: $request) extends CursorPaginator
        {
            protected function getNextCursor(Response $response): int|string
            {
                return $response->json('next_cursor');
            }

            protected function isLastPage(Response $response): bool
            {
                return is_null($response->json('next_cursor'));
            }

            protected function getPageItems(Response $response, Request $request): array
            {
                return $response->json('items');
            }
        };
    }

    public function setSessionId(string $sessionId): void
    {
        $this->sessionId = $sessionId;
    }

    protected function defaultHeaders(): array
    {
        return array_filter(['X-Session-ID' => $this->sessionId]);
    }
}
