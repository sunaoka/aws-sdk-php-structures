<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationConfigurations;

trait ListIntegrationConfigurationsTrait
{
    /**
     * @param ListIntegrationConfigurationsRequest $args
     * @return ListIntegrationConfigurationsResponse
     */
    public function listIntegrationConfigurations(ListIntegrationConfigurationsRequest $args)
    {
        $result = parent::listIntegrationConfigurations($args->toArray());
        return new ListIntegrationConfigurationsResponse($result->toArray());
    }
}
