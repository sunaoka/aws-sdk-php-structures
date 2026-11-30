<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticPersonaConfigurations;

trait ListAgenticPersonaConfigurationsTrait
{
    /**
     * @param ListAgenticPersonaConfigurationsRequest $args
     * @return ListAgenticPersonaConfigurationsResponse
     */
    public function listAgenticPersonaConfigurations(ListAgenticPersonaConfigurationsRequest $args)
    {
        $result = parent::listAgenticPersonaConfigurations($args->toArray());
        return new ListAgenticPersonaConfigurationsResponse($result->toArray());
    }
}
