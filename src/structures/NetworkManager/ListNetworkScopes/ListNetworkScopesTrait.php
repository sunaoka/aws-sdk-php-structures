<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListNetworkScopes;

trait ListNetworkScopesTrait
{
    /**
     * @param ListNetworkScopesRequest $args
     * @return ListNetworkScopesResponse
     */
    public function listNetworkScopes(ListNetworkScopesRequest $args)
    {
        $result = parent::listNetworkScopes($args->toArray());
        return new ListNetworkScopesResponse($result->toArray());
    }
}
