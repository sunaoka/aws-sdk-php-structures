<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\ListDomainReplicaDefinitions;

trait ListDomainReplicaDefinitionsTrait
{
    /**
     * @param ListDomainReplicaDefinitionsRequest $args
     * @return ListDomainReplicaDefinitionsResponse
     */
    public function listDomainReplicaDefinitions(ListDomainReplicaDefinitionsRequest $args)
    {
        $result = parent::listDomainReplicaDefinitions($args->toArray());
        return new ListDomainReplicaDefinitionsResponse($result->toArray());
    }
}
