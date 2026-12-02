<?php

namespace Sunaoka\Aws\Structures\Continuum\DeleteSupplyChainPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $id
 */
class DeleteSupplyChainPolicyRequest extends Request
{
    /**
     * @param array{id: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
