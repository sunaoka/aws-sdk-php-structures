<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateAgenticPersonaConfiguration;

trait CreateAgenticPersonaConfigurationTrait
{
    /**
     * @param CreateAgenticPersonaConfigurationRequest $args
     * @return CreateAgenticPersonaConfigurationResponse
     */
    public function createAgenticPersonaConfiguration(CreateAgenticPersonaConfigurationRequest $args)
    {
        $result = parent::createAgenticPersonaConfiguration($args->toArray());
        return new CreateAgenticPersonaConfigurationResponse($result->toArray());
    }
}
