<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateSupplyChainPolicyException;

trait CreateSupplyChainPolicyExceptionTrait
{
    /**
     * @param CreateSupplyChainPolicyExceptionRequest $args
     * @return CreateSupplyChainPolicyExceptionResponse
     */
    public function createSupplyChainPolicyException(CreateSupplyChainPolicyExceptionRequest $args)
    {
        $result = parent::createSupplyChainPolicyException($args->toArray());
        return new CreateSupplyChainPolicyExceptionResponse($result->toArray());
    }
}
