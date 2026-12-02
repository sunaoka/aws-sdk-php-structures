<?php

namespace Sunaoka\Aws\Structures\Continuum\GetSupplyChainPolicyException;

trait GetSupplyChainPolicyExceptionTrait
{
    /**
     * @param GetSupplyChainPolicyExceptionRequest $args
     * @return GetSupplyChainPolicyExceptionResponse
     */
    public function getSupplyChainPolicyException(GetSupplyChainPolicyExceptionRequest $args)
    {
        $result = parent::getSupplyChainPolicyException($args->toArray());
        return new GetSupplyChainPolicyExceptionResponse($result->toArray());
    }
}
