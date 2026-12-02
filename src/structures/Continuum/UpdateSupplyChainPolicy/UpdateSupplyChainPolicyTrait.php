<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateSupplyChainPolicy;

trait UpdateSupplyChainPolicyTrait
{
    /**
     * @param UpdateSupplyChainPolicyRequest $args
     * @return UpdateSupplyChainPolicyResponse
     */
    public function updateSupplyChainPolicy(UpdateSupplyChainPolicyRequest $args)
    {
        $result = parent::updateSupplyChainPolicy($args->toArray());
        return new UpdateSupplyChainPolicyResponse($result->toArray());
    }
}
