<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore;

trait GetResilienceScoreTrait
{
    /**
     * @param GetResilienceScoreRequest $args
     * @return GetResilienceScoreResponse
     */
    public function getResilienceScore(GetResilienceScoreRequest $args)
    {
        $result = parent::getResilienceScore($args->toArray());
        return new GetResilienceScoreResponse($result->toArray());
    }
}
