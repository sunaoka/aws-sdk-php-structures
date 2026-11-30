<?php

namespace Sunaoka\Aws\Structures\Emr\GetSystemTablesConfiguration;

trait GetSystemTablesConfigurationTrait
{
    /**
     * @param GetSystemTablesConfigurationRequest $args
     * @return GetSystemTablesConfigurationResponse
     */
    public function getSystemTablesConfiguration(GetSystemTablesConfigurationRequest $args)
    {
        $result = parent::getSystemTablesConfiguration($args->toArray());
        return new GetSystemTablesConfigurationResponse($result->toArray());
    }
}
