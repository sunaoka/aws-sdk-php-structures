<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\PutScoringConfiguration;

trait PutScoringConfigurationTrait
{
    /**
     * @param PutScoringConfigurationRequest $args
     * @return PutScoringConfigurationResponse
     */
    public function putScoringConfiguration(PutScoringConfigurationRequest $args)
    {
        $result = parent::putScoringConfiguration($args->toArray());
        return new PutScoringConfigurationResponse($result->toArray());
    }
}
