<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests;

use Saloon\Enums\Method;
use Saloon\Http\Request;

abstract class BaseRequest extends Request
{
    protected Method $method = Method::GET;

    /**
     * Get constructor parameters as an associative array without null values
     */
    protected function getConstructorParams(): array
    {
        $parameters = [];

        foreach (
            (new \ReflectionClass($this))
                ->getConstructor()
                ->getParameters() as $param
        ) {
            $name = $param->getName();
            $parameters[$name] = $this->{$name};
        }

        return array_filter(
            $parameters,
            fn ($value) => $value !== null,
        );
    }

    /**
     * Ensure at least one of the given fields is not null
     */
    protected function requireOneOf(string ...$fields): void
    {
        foreach ($fields as $field) {
            if ($this->{$field} !== null) {
                return;
            }
        }

        throw new \InvalidArgumentException(
            'Either '.implode(' or ', $fields).' is required.'
        );
    }
}
