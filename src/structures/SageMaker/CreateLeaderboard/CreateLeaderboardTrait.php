<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateLeaderboard;

trait CreateLeaderboardTrait
{
    /**
     * @param CreateLeaderboardRequest $args
     * @return CreateLeaderboardResponse
     */
    public function createLeaderboard(CreateLeaderboardRequest $args)
    {
        $result = parent::createLeaderboard($args->toArray());
        return new CreateLeaderboardResponse($result->toArray());
    }
}
