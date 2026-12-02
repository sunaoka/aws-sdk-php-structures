<?php

namespace Sunaoka\Aws\Structures\Continuum\ListSupplyChainPolicies;

trait ListSupplyChainPoliciesTrait
{
    /**
     * @param ListSupplyChainPoliciesRequest $args
     * @return ListSupplyChainPoliciesResponse
     */
    public function listSupplyChainPolicies(ListSupplyChainPoliciesRequest $args)
    {
        $result = parent::listSupplyChainPolicies($args->toArray());
        return new ListSupplyChainPoliciesResponse($result->toArray());
    }
}
