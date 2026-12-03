<?php

namespace Sunaoka\Aws\Structures\NetworkManager\UpdateNetworkScope;

trait UpdateNetworkScopeTrait
{
    /**
     * @param UpdateNetworkScopeRequest $args
     * @return UpdateNetworkScopeResponse
     */
    public function updateNetworkScope(UpdateNetworkScopeRequest $args)
    {
        $result = parent::updateNetworkScope($args->toArray());
        return new UpdateNetworkScopeResponse($result->toArray());
    }
}
