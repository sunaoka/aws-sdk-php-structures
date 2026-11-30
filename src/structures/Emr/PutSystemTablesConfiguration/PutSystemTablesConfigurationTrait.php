<?php

namespace Sunaoka\Aws\Structures\Emr\PutSystemTablesConfiguration;

trait PutSystemTablesConfigurationTrait
{
    /**
     * @param PutSystemTablesConfigurationRequest $args
     * @return PutSystemTablesConfigurationResponse
     */
    public function putSystemTablesConfiguration(PutSystemTablesConfigurationRequest $args)
    {
        $result = parent::putSystemTablesConfiguration($args->toArray());
        return new PutSystemTablesConfigurationResponse($result->toArray());
    }
}
