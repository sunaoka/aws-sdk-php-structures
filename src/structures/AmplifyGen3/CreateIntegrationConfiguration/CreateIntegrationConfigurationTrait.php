<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateIntegrationConfiguration;

trait CreateIntegrationConfigurationTrait
{
    /**
     * @param CreateIntegrationConfigurationRequest $args
     * @return CreateIntegrationConfigurationResponse
     */
    public function createIntegrationConfiguration(CreateIntegrationConfigurationRequest $args)
    {
        $result = parent::createIntegrationConfiguration($args->toArray());
        return new CreateIntegrationConfigurationResponse($result->toArray());
    }
}
