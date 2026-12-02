<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateEnvironmentConnection;

trait CreateEnvironmentConnectionTrait
{
    /**
     * @param CreateEnvironmentConnectionRequest $args
     * @return CreateEnvironmentConnectionResponse
     */
    public function createEnvironmentConnection(CreateEnvironmentConnectionRequest $args)
    {
        $result = parent::createEnvironmentConnection($args->toArray());
        return new CreateEnvironmentConnectionResponse($result->toArray());
    }
}
