<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateIntegrationConfiguration;

trait UpdateIntegrationConfigurationTrait
{
    /**
     * @param UpdateIntegrationConfigurationRequest $args
     * @return UpdateIntegrationConfigurationResponse
     */
    public function updateIntegrationConfiguration(UpdateIntegrationConfigurationRequest $args)
    {
        $result = parent::updateIntegrationConfiguration($args->toArray());
        return new UpdateIntegrationConfigurationResponse($result->toArray());
    }
}
