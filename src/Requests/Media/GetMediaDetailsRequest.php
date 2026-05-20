<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\Media;

use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get media info by pk, media id, shortcode, or URL
 */
class GetMediaDetailsRequest extends BaseRequest
{
    public function __construct(
        protected ?int $pk = null,
        protected ?string $id = null,
        protected ?string $code = null,
        protected ?string $url = null,
        protected bool $use_cache = true,
    ) {
        $this->requireOneOf('pk', 'id', 'code', 'url');
    }

    public function resolveEndpoint(): string
    {
        return '/media';
    }

    public function defaultQuery(): array
    {
        return $this->getConstructorParams();
    }
}
