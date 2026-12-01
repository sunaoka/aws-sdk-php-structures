<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DeletePremiumRepositoryPolicy;

trait DeletePremiumRepositoryPolicyTrait
{
    /**
     * @param DeletePremiumRepositoryPolicyRequest $args
     * @return DeletePremiumRepositoryPolicyResponse
     */
    public function deletePremiumRepositoryPolicy(DeletePremiumRepositoryPolicyRequest $args)
    {
        $result = parent::deletePremiumRepositoryPolicy($args->toArray());
        return new DeletePremiumRepositoryPolicyResponse($result->toArray());
    }
}
