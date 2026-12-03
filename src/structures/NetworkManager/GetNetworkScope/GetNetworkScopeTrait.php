<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetNetworkScope;

trait GetNetworkScopeTrait
{
    /**
     * @param GetNetworkScopeRequest $args
     * @return GetNetworkScopeResponse
     */
    public function getNetworkScope(GetNetworkScopeRequest $args)
    {
        $result = parent::getNetworkScope($args->toArray());
        return new GetNetworkScopeResponse($result->toArray());
    }
}
