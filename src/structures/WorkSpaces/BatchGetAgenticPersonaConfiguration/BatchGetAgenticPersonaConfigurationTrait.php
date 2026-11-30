<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticPersonaConfiguration;

trait BatchGetAgenticPersonaConfigurationTrait
{
    /**
     * @param BatchGetAgenticPersonaConfigurationRequest $args
     * @return BatchGetAgenticPersonaConfigurationResponse
     */
    public function batchGetAgenticPersonaConfiguration(BatchGetAgenticPersonaConfigurationRequest $args)
    {
        $result = parent::batchGetAgenticPersonaConfiguration($args->toArray());
        return new BatchGetAgenticPersonaConfigurationResponse($result->toArray());
    }
}
