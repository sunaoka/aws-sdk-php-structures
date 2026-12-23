<?php

namespace Sunaoka\Aws\Structures\Account\GetPrimaryEmail;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $AccountId
 */
class GetPrimaryEmailRequest extends Request
{
    /**
     * @param array{AccountId?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
