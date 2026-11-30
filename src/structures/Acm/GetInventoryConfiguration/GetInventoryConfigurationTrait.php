<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryConfiguration;

trait GetInventoryConfigurationTrait
{
    /**
     * @param GetInventoryConfigurationRequest $args
     * @return GetInventoryConfigurationResponse
     */
    public function getInventoryConfiguration(GetInventoryConfigurationRequest $args)
    {
        $result = parent::getInventoryConfiguration($args->toArray());
        return new GetInventoryConfigurationResponse($result->toArray());
    }
}
