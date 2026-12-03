<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DisassociateNetworkScopePrincipal;

trait DisassociateNetworkScopePrincipalTrait
{
    /**
     * @param DisassociateNetworkScopePrincipalRequest $args
     * @return DisassociateNetworkScopePrincipalResponse
     */
    public function disassociateNetworkScopePrincipal(DisassociateNetworkScopePrincipalRequest $args)
    {
        $result = parent::disassociateNetworkScopePrincipal($args->toArray());
        return new DisassociateNetworkScopePrincipalResponse($result->toArray());
    }
}
