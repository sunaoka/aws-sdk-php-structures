<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation;

trait GetPlanRecommendationTrait
{
    /**
     * @param GetPlanRecommendationRequest $args
     * @return GetPlanRecommendationResponse
     */
    public function getPlanRecommendation(GetPlanRecommendationRequest $args)
    {
        $result = parent::getPlanRecommendation($args->toArray());
        return new GetPlanRecommendationResponse($result->toArray());
    }
}
