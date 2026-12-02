<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainPolicy;

trait GetSupplyChainPolicyTrait
{
    /**
     * @param GetSupplyChainPolicyRequest $args
     * @return GetSupplyChainPolicyResponse
     */
    public function getSupplyChainPolicy(GetSupplyChainPolicyRequest $args)
    {
        $result = parent::getSupplyChainPolicy($args->toArray());
        return new GetSupplyChainPolicyResponse($result->toArray());
    }
}
