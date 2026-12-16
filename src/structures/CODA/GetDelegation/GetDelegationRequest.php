<?php

namespace Sunaoka\Aws\Structures\CODA\GetDelegation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DelegationArn
 */
class GetDelegationRequest extends Request
{
    /**
     * @param array{DelegationArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
