<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetIntegrationConnection;

trait GetIntegrationConnectionTrait
{
    /**
     * @param GetIntegrationConnectionRequest $args
     * @return GetIntegrationConnectionResponse
     */
    public function getIntegrationConnection(GetIntegrationConnectionRequest $args)
    {
        $result = parent::getIntegrationConnection($args->toArray());
        return new GetIntegrationConnectionResponse($result->toArray());
    }
}
