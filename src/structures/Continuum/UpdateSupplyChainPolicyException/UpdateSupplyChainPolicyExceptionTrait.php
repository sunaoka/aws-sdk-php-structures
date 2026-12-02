<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateSupplyChainPolicyException;

trait UpdateSupplyChainPolicyExceptionTrait
{
    /**
     * @param UpdateSupplyChainPolicyExceptionRequest $args
     * @return UpdateSupplyChainPolicyExceptionResponse
     */
    public function updateSupplyChainPolicyException(UpdateSupplyChainPolicyExceptionRequest $args)
    {
        $result = parent::updateSupplyChainPolicyException($args->toArray());
        return new UpdateSupplyChainPolicyExceptionResponse($result->toArray());
    }
}
