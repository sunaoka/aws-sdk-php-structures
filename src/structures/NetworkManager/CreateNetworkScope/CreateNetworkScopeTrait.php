<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateNetworkScope;

trait CreateNetworkScopeTrait
{
    /**
     * @param CreateNetworkScopeRequest $args
     * @return CreateNetworkScopeResponse
     */
    public function createNetworkScope(CreateNetworkScopeRequest $args)
    {
        $result = parent::createNetworkScope($args->toArray());
        return new CreateNetworkScopeResponse($result->toArray());
    }
}
