<?php

namespace Sunaoka\Aws\Structures\CloudFormation\DeleteTypePolicy;

trait DeleteTypePolicyTrait
{
    /**
     * @param DeleteTypePolicyRequest $args
     * @return DeleteTypePolicyResponse
     */
    public function deleteTypePolicy(DeleteTypePolicyRequest $args)
    {
        $result = parent::deleteTypePolicy($args->toArray());
        return new DeleteTypePolicyResponse($result->toArray());
    }
}
