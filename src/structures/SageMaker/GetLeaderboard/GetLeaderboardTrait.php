<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetLeaderboard;

trait GetLeaderboardTrait
{
    /**
     * @param GetLeaderboardRequest $args
     * @return GetLeaderboardResponse
     */
    public function getLeaderboard(GetLeaderboardRequest $args)
    {
        $result = parent::getLeaderboard($args->toArray());
        return new GetLeaderboardResponse($result->toArray());
    }
}
