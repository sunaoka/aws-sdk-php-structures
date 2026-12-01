<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\PutIntentDefinition;

trait PutIntentDefinitionTrait
{
    /**
     * @param PutIntentDefinitionRequest $args
     * @return PutIntentDefinitionResponse
     */
    public function putIntentDefinition(PutIntentDefinitionRequest $args)
    {
        $result = parent::putIntentDefinition($args->toArray());
        return new PutIntentDefinitionResponse($result->toArray());
    }
}
