<?php

namespace Sunaoka\Aws\Structures\NetworkManager\AssociateNetworkScopePrincipal;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkScopeId
 * @property string $Principal
 */
class AssociateNetworkScopePrincipalRequest extends Request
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
