<?php

namespace Sunaoka\Aws\Structures\CODA\PutAccessGroupPolicy;

trait PutAccessGroupPolicyTrait
{
    /**
     * @param PutAccessGroupPolicyRequest $args
     * @return PutAccessGroupPolicyResponse
     */
    public function putAccessGroupPolicy(PutAccessGroupPolicyRequest $args)
    {
        $result = parent::putAccessGroupPolicy($args->toArray());
        return new PutAccessGroupPolicyResponse($result->toArray());
    }
}
