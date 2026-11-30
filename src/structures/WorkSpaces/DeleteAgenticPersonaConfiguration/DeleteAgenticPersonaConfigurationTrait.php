<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DeleteAgenticPersonaConfiguration;

trait DeleteAgenticPersonaConfigurationTrait
{
    /**
     * @param DeleteAgenticPersonaConfigurationRequest $args
     * @return DeleteAgenticPersonaConfigurationResponse
     */
    public function deleteAgenticPersonaConfiguration(DeleteAgenticPersonaConfigurationRequest $args)
    {
        $result = parent::deleteAgenticPersonaConfiguration($args->toArray());
        return new DeleteAgenticPersonaConfigurationResponse($result->toArray());
    }
}
