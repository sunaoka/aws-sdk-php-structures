<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\DeleteIntentDefinition;

trait DeleteIntentDefinitionTrait
{
    /**
     * @param DeleteIntentDefinitionRequest $args
     * @return DeleteIntentDefinitionResponse
     */
    public function deleteIntentDefinition(DeleteIntentDefinitionRequest $args)
    {
        $result = parent::deleteIntentDefinition($args->toArray());
        return new DeleteIntentDefinitionResponse($result->toArray());
    }
}
