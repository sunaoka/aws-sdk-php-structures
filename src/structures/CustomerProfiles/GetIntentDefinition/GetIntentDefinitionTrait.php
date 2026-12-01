<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\GetIntentDefinition;

trait GetIntentDefinitionTrait
{
    /**
     * @param GetIntentDefinitionRequest $args
     * @return GetIntentDefinitionResponse
     */
    public function getIntentDefinition(GetIntentDefinitionRequest $args)
    {
        $result = parent::getIntentDefinition($args->toArray());
        return new GetIntentDefinitionResponse($result->toArray());
    }
}
