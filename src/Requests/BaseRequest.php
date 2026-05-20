<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

abstract class BaseRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * Return constructor parameters as array
     */
    protected function getConstructorParams(): array
    {
        $parameters = [];
        foreach (new \ReflectionClass($this)->getConstructor()->getParameters() as $param) {
            $name = $param->getName();
            $parameters[$name] = $this->{$name};
        }

        return $parameters;
    }

    protected function normalize(array|object $data): array
    {
        return array_filter(
            is_object($data)
                ? get_object_vars($data)
                : $data,
            fn ($value) => $value !== null,
        );
    }

    protected function dtoBody(object $dto): array
    {
        return $this->normalize($dto);
    }
}
