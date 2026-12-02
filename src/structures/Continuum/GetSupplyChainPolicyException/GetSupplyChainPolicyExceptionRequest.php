<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainPolicyException;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $id
 */
class GetSupplyChainPolicyExceptionRequest extends Request
{
    /**
     * @param array{id: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
