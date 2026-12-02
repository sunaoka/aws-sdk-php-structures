<?php

namespace Sunaoka\Aws\Structures\Context\DeleteCurationPolicy;

trait DeleteCurationPolicyTrait
{
    /**
     * @param DeleteCurationPolicyRequest $args
     * @return DeleteCurationPolicyResponse
     */
    public function deleteCurationPolicy(DeleteCurationPolicyRequest $args)
    {
        $result = parent::deleteCurationPolicy($args->toArray());
        return new DeleteCurationPolicyResponse($result->toArray());
    }
}
