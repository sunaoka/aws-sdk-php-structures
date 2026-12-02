<?php

namespace Sunaoka\Aws\Structures\Continuum\ListSupplyChainPolicyExceptions;

trait ListSupplyChainPolicyExceptionsTrait
{
    /**
     * @param ListSupplyChainPolicyExceptionsRequest $args
     * @return ListSupplyChainPolicyExceptionsResponse
     */
    public function listSupplyChainPolicyExceptions(ListSupplyChainPolicyExceptionsRequest $args)
    {
        $result = parent::listSupplyChainPolicyExceptions($args->toArray());
        return new ListSupplyChainPolicyExceptionsResponse($result->toArray());
    }
}
