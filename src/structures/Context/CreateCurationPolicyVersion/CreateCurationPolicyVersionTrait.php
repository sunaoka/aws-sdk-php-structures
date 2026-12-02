<?php

namespace Sunaoka\Aws\Structures\Context\CreateCurationPolicyVersion;

trait CreateCurationPolicyVersionTrait
{
    /**
     * @param CreateCurationPolicyVersionRequest $args
     * @return CreateCurationPolicyVersionResponse
     */
    public function createCurationPolicyVersion(CreateCurationPolicyVersionRequest $args)
    {
        $result = parent::createCurationPolicyVersion($args->toArray());
        return new CreateCurationPolicyVersionResponse($result->toArray());
    }
}
