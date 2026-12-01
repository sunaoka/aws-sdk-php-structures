<?php

namespace Sunaoka\Aws\Structures\ECRPublic\GetPremiumRepositoryPolicy;

trait GetPremiumRepositoryPolicyTrait
{
    /**
     * @param GetPremiumRepositoryPolicyRequest $args
     * @return GetPremiumRepositoryPolicyResponse
     */
    public function getPremiumRepositoryPolicy(GetPremiumRepositoryPolicyRequest $args)
    {
        $result = parent::getPremiumRepositoryPolicy($args->toArray());
        return new GetPremiumRepositoryPolicyResponse($result->toArray());
    }
}
