<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListLeaderboards;

trait ListLeaderboardsTrait
{
    /**
     * @param ListLeaderboardsRequest $args
     * @return ListLeaderboardsResponse
     */
    public function listLeaderboards(ListLeaderboardsRequest $args)
    {
        $result = parent::listLeaderboards($args->toArray());
        return new ListLeaderboardsResponse($result->toArray());
    }
}
