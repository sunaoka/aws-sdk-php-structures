<?php

namespace Sunaoka\Aws\Structures\CODA\GetAccessGroupPolicy;

trait GetAccessGroupPolicyTrait
{
    /**
     * @param GetAccessGroupPolicyRequest $args
     * @return GetAccessGroupPolicyResponse
     */
    public function getAccessGroupPolicy(GetAccessGroupPolicyRequest $args)
    {
        $result = parent::getAccessGroupPolicy($args->toArray());
        return new GetAccessGroupPolicyResponse($result->toArray());
    }
}
