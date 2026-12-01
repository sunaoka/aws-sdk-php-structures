<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DeletePremiumRepository;

trait DeletePremiumRepositoryTrait
{
    /**
     * @param DeletePremiumRepositoryRequest $args
     * @return DeletePremiumRepositoryResponse
     */
    public function deletePremiumRepository(DeletePremiumRepositoryRequest $args)
    {
        $result = parent::deletePremiumRepository($args->toArray());
        return new DeletePremiumRepositoryResponse($result->toArray());
    }
}
