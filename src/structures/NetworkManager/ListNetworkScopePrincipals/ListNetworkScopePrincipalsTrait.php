<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListNetworkScopePrincipals;

trait ListNetworkScopePrincipalsTrait
{
    /**
     * @param ListNetworkScopePrincipalsRequest $args
     * @return ListNetworkScopePrincipalsResponse
     */
    public function listNetworkScopePrincipals(ListNetworkScopePrincipalsRequest $args)
    {
        $result = parent::listNetworkScopePrincipals($args->toArray());
        return new ListNetworkScopePrincipalsResponse($result->toArray());
    }
}
