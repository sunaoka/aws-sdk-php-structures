<?php

namespace Sunaoka\Aws\Structures\Context\UpdateCurationPolicy;

trait UpdateCurationPolicyTrait
{
    /**
     * @param UpdateCurationPolicyRequest $args
     * @return UpdateCurationPolicyResponse
     */
    public function updateCurationPolicy(UpdateCurationPolicyRequest $args)
    {
        $result = parent::updateCurationPolicy($args->toArray());
        return new UpdateCurationPolicyResponse($result->toArray());
    }
}
