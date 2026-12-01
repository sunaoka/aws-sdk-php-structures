<?php

namespace Sunaoka\Aws\Structures\ECRPublic\DisassociateRepositories;

trait DisassociateRepositoriesTrait
{
    /**
     * @param DisassociateRepositoriesRequest $args
     * @return DisassociateRepositoriesResponse
     */
    public function disassociateRepositories(DisassociateRepositoriesRequest $args)
    {
        $result = parent::disassociateRepositories($args->toArray());
        return new DisassociateRepositoriesResponse($result->toArray());
    }
}
