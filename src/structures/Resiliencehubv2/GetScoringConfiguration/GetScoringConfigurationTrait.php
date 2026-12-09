<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetScoringConfiguration;

trait GetScoringConfigurationTrait
{
    /**
     * @param GetScoringConfigurationRequest $args
     * @return GetScoringConfigurationResponse
     */
    public function getScoringConfiguration(GetScoringConfigurationRequest $args)
    {
        $result = parent::getScoringConfiguration($args->toArray());
        return new GetScoringConfigurationResponse($result->toArray());
    }
}
