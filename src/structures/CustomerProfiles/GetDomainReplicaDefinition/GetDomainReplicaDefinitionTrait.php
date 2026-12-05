<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\GetDomainReplicaDefinition;

trait GetDomainReplicaDefinitionTrait
{
    /**
     * @param GetDomainReplicaDefinitionRequest $args
     * @return GetDomainReplicaDefinitionResponse
     */
    public function getDomainReplicaDefinition(GetDomainReplicaDefinitionRequest $args)
    {
        $result = parent::getDomainReplicaDefinition($args->toArray());
        return new GetDomainReplicaDefinitionResponse($result->toArray());
    }
}
