<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteIntegrationConfiguration;

trait DeleteIntegrationConfigurationTrait
{
    /**
     * @param DeleteIntegrationConfigurationRequest $args
     * @return DeleteIntegrationConfigurationResponse
     */
    public function deleteIntegrationConfiguration(DeleteIntegrationConfigurationRequest $args)
    {
        $result = parent::deleteIntegrationConfiguration($args->toArray());
        return new DeleteIntegrationConfigurationResponse($result->toArray());
    }
}
