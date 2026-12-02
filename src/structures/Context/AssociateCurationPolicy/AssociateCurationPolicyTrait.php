<?php

namespace Sunaoka\Aws\Structures\Context\AssociateCurationPolicy;

trait AssociateCurationPolicyTrait
{
    /**
     * @param AssociateCurationPolicyRequest $args
     * @return AssociateCurationPolicyResponse
     */
    public function associateCurationPolicy(AssociateCurationPolicyRequest $args)
    {
        $result = parent::associateCurationPolicy($args->toArray());
        return new AssociateCurationPolicyResponse($result->toArray());
    }
}
