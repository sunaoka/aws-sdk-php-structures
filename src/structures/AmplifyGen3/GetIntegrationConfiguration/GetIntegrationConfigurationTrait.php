<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetIntegrationConfiguration;

trait GetIntegrationConfigurationTrait
{
    /**
     * @param GetIntegrationConfigurationRequest $args
     * @return GetIntegrationConfigurationResponse
     */
    public function getIntegrationConfiguration(GetIntegrationConfigurationRequest $args)
    {
        $result = parent::getIntegrationConfiguration($args->toArray());
        return new GetIntegrationConfigurationResponse($result->toArray());
    }
}
