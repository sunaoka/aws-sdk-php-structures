<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationConnections;

trait ListIntegrationConnectionsTrait
{
    /**
     * @param ListIntegrationConnectionsRequest $args
     * @return ListIntegrationConnectionsResponse
     */
    public function listIntegrationConnections(ListIntegrationConnectionsRequest $args)
    {
        $result = parent::listIntegrationConnections($args->toArray());
        return new ListIntegrationConnectionsResponse($result->toArray());
    }
}
