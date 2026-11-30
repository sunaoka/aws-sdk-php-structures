<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticWorkspaceConfiguration;

trait GetAgenticWorkspaceConfigurationTrait
{
    /**
     * @param GetAgenticWorkspaceConfigurationRequest $args
     * @return GetAgenticWorkspaceConfigurationResponse
     */
    public function getAgenticWorkspaceConfiguration(GetAgenticWorkspaceConfigurationRequest $args)
    {
        $result = parent::getAgenticWorkspaceConfiguration($args->toArray());
        return new GetAgenticWorkspaceConfigurationResponse($result->toArray());
    }
}
