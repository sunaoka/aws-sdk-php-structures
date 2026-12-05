<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\CreateDomainReplicaDefinition;

trait CreateDomainReplicaDefinitionTrait
{
    /**
     * @param CreateDomainReplicaDefinitionRequest $args
     * @return CreateDomainReplicaDefinitionResponse
     */
    public function createDomainReplicaDefinition(CreateDomainReplicaDefinitionRequest $args)
    {
        $result = parent::createDomainReplicaDefinition($args->toArray());
        return new CreateDomainReplicaDefinitionResponse($result->toArray());
    }
}
