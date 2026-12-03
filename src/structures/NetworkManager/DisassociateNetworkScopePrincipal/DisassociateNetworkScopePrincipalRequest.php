<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DisassociateNetworkScopePrincipal;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkScopeId
 * @property string $Principal
 */
class DisassociateNetworkScopePrincipalRequest extends Request
{
    /**
     * @param array{
     *     NetworkScopeId: string,
     *     Principal: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
