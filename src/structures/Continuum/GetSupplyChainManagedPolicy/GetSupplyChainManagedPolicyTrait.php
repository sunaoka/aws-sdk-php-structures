<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainManagedPolicy;

trait GetSupplyChainManagedPolicyTrait
{
    /**
     * @param GetSupplyChainManagedPolicyRequest $args
     * @return GetSupplyChainManagedPolicyResponse
     */
    public function getSupplyChainManagedPolicy(GetSupplyChainManagedPolicyRequest $args)
    {
        $result = parent::getSupplyChainManagedPolicy($args->toArray());
        return new GetSupplyChainManagedPolicyResponse($result->toArray());
    }
}
