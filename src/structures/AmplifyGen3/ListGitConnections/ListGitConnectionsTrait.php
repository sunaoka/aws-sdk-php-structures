<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListGitConnections;

trait ListGitConnectionsTrait
{
    /**
     * @param ListGitConnectionsRequest $args
     * @return ListGitConnectionsResponse
     */
    public function listGitConnections(ListGitConnectionsRequest $args)
    {
        $result = parent::listGitConnections($args->toArray());
        return new ListGitConnectionsResponse($result->toArray());
    }
}
