<?php

namespace Sunaoka\Aws\Structures\ECRPublic\CreatePremiumRepository;

trait CreatePremiumRepositoryTrait
{
    /**
     * @param CreatePremiumRepositoryRequest $args
     * @return CreatePremiumRepositoryResponse
     */
    public function createPremiumRepository(CreatePremiumRepositoryRequest $args)
    {
        $result = parent::createPremiumRepository($args->toArray());
        return new CreatePremiumRepositoryResponse($result->toArray());
    }
}
