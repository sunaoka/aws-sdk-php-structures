<?php

namespace Sunaoka\Aws\Structures\CloudFormation\GetTypePolicy;

trait GetTypePolicyTrait
{
    /**
     * @param GetTypePolicyRequest $args
     * @return GetTypePolicyResponse
     */
    public function getTypePolicy(GetTypePolicyRequest $args)
    {
        $result = parent::getTypePolicy($args->toArray());
        return new GetTypePolicyResponse($result->toArray());
    }
}
