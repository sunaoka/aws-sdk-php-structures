<?php

namespace Sunaoka\Aws\Structures\Context\CreateCurationPolicy;

trait CreateCurationPolicyTrait
{
    /**
     * @param CreateCurationPolicyRequest $args
     * @return CreateCurationPolicyResponse
     */
    public function createCurationPolicy(CreateCurationPolicyRequest $args)
    {
        $result = parent::createCurationPolicy($args->toArray());
        return new CreateCurationPolicyResponse($result->toArray());
    }
}
