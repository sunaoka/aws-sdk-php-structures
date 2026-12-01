<?php

namespace Sunaoka\Aws\Structures\SageMaker\DeleteLeaderboard;

trait DeleteLeaderboardTrait
{
    /**
     * @param DeleteLeaderboardRequest $args
     * @return DeleteLeaderboardResponse
     */
    public function deleteLeaderboard(DeleteLeaderboardRequest $args)
    {
        $result = parent::deleteLeaderboard($args->toArray());
        return new DeleteLeaderboardResponse($result->toArray());
    }
}
