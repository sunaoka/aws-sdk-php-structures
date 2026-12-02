<?php

namespace Sunaoka\Aws\Structures\Context\GetCurationPolicy;

trait GetCurationPolicyTrait
{
    /**
     * @param GetCurationPolicyRequest $args
     * @return GetCurationPolicyResponse
     */
    public function getCurationPolicy(GetCurationPolicyRequest $args)
    {
        $result = parent::getCurationPolicy($args->toArray());
        return new GetCurationPolicyResponse($result->toArray());
    }
}
