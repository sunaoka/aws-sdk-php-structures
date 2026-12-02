<?php

namespace Sunaoka\Aws\Structures\Context\ListCurationPolicies;

trait ListCurationPoliciesTrait
{
    /**
     * @param ListCurationPoliciesRequest $args
     * @return ListCurationPoliciesResponse
     */
    public function listCurationPolicies(ListCurationPoliciesRequest $args)
    {
        $result = parent::listCurationPolicies($args->toArray());
        return new ListCurationPoliciesResponse($result->toArray());
    }
}
