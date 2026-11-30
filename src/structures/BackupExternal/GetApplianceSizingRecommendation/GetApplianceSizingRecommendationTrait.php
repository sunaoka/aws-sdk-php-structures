<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetApplianceSizingRecommendation;

trait GetApplianceSizingRecommendationTrait
{
    /**
     * @param GetApplianceSizingRecommendationRequest $args
     * @return GetApplianceSizingRecommendationResponse
     */
    public function getApplianceSizingRecommendation(GetApplianceSizingRecommendationRequest $args)
    {
        $result = parent::getApplianceSizingRecommendation($args->toArray());
        return new GetApplianceSizingRecommendationResponse($result->toArray());
    }
}
