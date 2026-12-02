<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $id
 */
class GetSupplyChainPolicyRequest extends Request
{
    /**
     * @param array{id: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
