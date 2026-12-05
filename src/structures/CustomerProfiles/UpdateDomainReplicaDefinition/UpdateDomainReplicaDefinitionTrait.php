<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\UpdateDomainReplicaDefinition;

trait UpdateDomainReplicaDefinitionTrait
{
    /**
     * @param UpdateDomainReplicaDefinitionRequest $args
     * @return UpdateDomainReplicaDefinitionResponse
     */
    public function updateDomainReplicaDefinition(UpdateDomainReplicaDefinitionRequest $args)
    {
        $result = parent::updateDomainReplicaDefinition($args->toArray());
        return new UpdateDomainReplicaDefinitionResponse($result->toArray());
    }
}
