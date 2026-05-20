<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\Media;

use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get a page of media comments
 */
class GetMediaCommentsRequest extends BaseRequest
{
    public function __construct(
        protected string $media_id,
        protected ?int $amount = null,
        protected ?string $cursor = null,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/media/comments';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
