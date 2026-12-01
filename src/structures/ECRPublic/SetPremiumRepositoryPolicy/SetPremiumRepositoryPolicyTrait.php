<?php

namespace Sunaoka\Aws\Structures\ECRPublic\SetPremiumRepositoryPolicy;

trait SetPremiumRepositoryPolicyTrait
{
    /**
     * @param SetPremiumRepositoryPolicyRequest $args
     * @return SetPremiumRepositoryPolicyResponse
     */
    public function setPremiumRepositoryPolicy(SetPremiumRepositoryPolicyRequest $args)
    {
        $result = parent::setPremiumRepositoryPolicy($args->toArray());
        return new SetPremiumRepositoryPolicyResponse($result->toArray());
    }
}
