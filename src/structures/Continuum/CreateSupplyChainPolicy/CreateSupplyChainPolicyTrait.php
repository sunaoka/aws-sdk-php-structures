<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateSupplyChainPolicy;

trait CreateSupplyChainPolicyTrait
{
    /**
     * @param CreateSupplyChainPolicyRequest $args
     * @return CreateSupplyChainPolicyResponse
     */
    public function createSupplyChainPolicy(CreateSupplyChainPolicyRequest $args)
    {
        $result = parent::createSupplyChainPolicy($args->toArray());
        return new CreateSupplyChainPolicyResponse($result->toArray());
    }
}
