<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainManagedPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $id
 */
class GetSupplyChainManagedPolicyRequest extends Request
{
    /**
     * @param array{id: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
