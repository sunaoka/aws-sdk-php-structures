<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateIntegrationConnection;

trait CreateIntegrationConnectionTrait
{
    /**
     * @param CreateIntegrationConnectionRequest $args
     * @return CreateIntegrationConnectionResponse
     */
    public function createIntegrationConnection(CreateIntegrationConnectionRequest $args)
    {
        $result = parent::createIntegrationConnection($args->toArray());
        return new CreateIntegrationConnectionResponse($result->toArray());
    }
}
