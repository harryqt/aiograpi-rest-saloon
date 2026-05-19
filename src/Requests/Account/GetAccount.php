<?php

declare(strict_types=1);

namespace Harryqt\Aiograpi\Requests\Account;

use Harryqt\Aiograpi\Requests\BaseRequest;

/**
 * Get authenticated account info
 */
class GetAccount extends BaseRequest
{
    public function resolveEndpoint(): string
    {
        return '/account';
    }
}
