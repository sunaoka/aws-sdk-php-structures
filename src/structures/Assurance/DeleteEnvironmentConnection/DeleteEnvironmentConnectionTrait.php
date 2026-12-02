<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteEnvironmentConnection;

trait DeleteEnvironmentConnectionTrait
{
    /**
     * @param DeleteEnvironmentConnectionRequest $args
     * @return DeleteEnvironmentConnectionResponse
     */
    public function deleteEnvironmentConnection(DeleteEnvironmentConnectionRequest $args)
    {
        $result = parent::deleteEnvironmentConnection($args->toArray());
        return new DeleteEnvironmentConnectionResponse($result->toArray());
    }
}
