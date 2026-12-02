<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnvironmentConnections;

trait ListEnvironmentConnectionsTrait
{
    /**
     * @param ListEnvironmentConnectionsRequest $args
     * @return ListEnvironmentConnectionsResponse
     */
    public function listEnvironmentConnections(ListEnvironmentConnectionsRequest $args)
    {
        $result = parent::listEnvironmentConnections($args->toArray());
        return new ListEnvironmentConnectionsResponse($result->toArray());
    }
}
