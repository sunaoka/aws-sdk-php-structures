<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateSupplyChainPolicy;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $id
 * @property Shapes\SupplyChainPolicy $policy
 */
class UpdateSupplyChainPolicyRequest extends Request
{
    /**
     * @param array{
     *     id: string,
     *     policy: Shapes\SupplyChainPolicy
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
