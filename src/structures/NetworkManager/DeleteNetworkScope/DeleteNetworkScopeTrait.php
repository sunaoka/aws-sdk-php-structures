<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DeleteNetworkScope;

trait DeleteNetworkScopeTrait
{
    /**
     * @param DeleteNetworkScopeRequest $args
     * @return DeleteNetworkScopeResponse
     */
    public function deleteNetworkScope(DeleteNetworkScopeRequest $args)
    {
        $result = parent::deleteNetworkScope($args->toArray());
        return new DeleteNetworkScopeResponse($result->toArray());
    }
}
