<?php

namespace Sunaoka\Aws\Structures\NetworkManager\AssociateNetworkScopePrincipal;

trait AssociateNetworkScopePrincipalTrait
{
    /**
     * @param AssociateNetworkScopePrincipalRequest $args
     * @return AssociateNetworkScopePrincipalResponse
     */
    public function associateNetworkScopePrincipal(AssociateNetworkScopePrincipalRequest $args)
    {
        $result = parent::associateNetworkScopePrincipal($args->toArray());
        return new AssociateNetworkScopePrincipalResponse($result->toArray());
    }
}
