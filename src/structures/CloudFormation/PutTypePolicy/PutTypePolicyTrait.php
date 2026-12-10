<?php

namespace Sunaoka\Aws\Structures\CloudFormation\PutTypePolicy;

trait PutTypePolicyTrait
{
    /**
     * @param PutTypePolicyRequest $args
     * @return PutTypePolicyResponse
     */
    public function putTypePolicy(PutTypePolicyRequest $args)
    {
        $result = parent::putTypePolicy($args->toArray());
        return new PutTypePolicyResponse($result->toArray());
    }
}
