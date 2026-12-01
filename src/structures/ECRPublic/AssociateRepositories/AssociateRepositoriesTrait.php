<?php

namespace Sunaoka\Aws\Structures\ECRPublic\AssociateRepositories;

trait AssociateRepositoriesTrait
{
    /**
     * @param AssociateRepositoriesRequest $args
     * @return AssociateRepositoriesResponse
     */
    public function associateRepositories(AssociateRepositoriesRequest $args)
    {
        $result = parent::associateRepositories($args->toArray());
        return new AssociateRepositoriesResponse($result->toArray());
    }
}
