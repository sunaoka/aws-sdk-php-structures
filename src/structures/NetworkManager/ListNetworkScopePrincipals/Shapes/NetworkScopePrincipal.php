<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListNetworkScopePrincipals\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $NetworkScopeId
 * @property string $Principal
 * @property list<string> $PrincipalRegions
 * @property 'ASSOCIATING'|'ASSOCIATED'|'FAILED'|'DISASSOCIATING'|'DISASSOCIATED'|'INACTIVE' $State
 * @property NetworkScopePrincipalStateReason|null $StateReason
 */
class NetworkScopePrincipal extends Shape
{
    /**
     * @param array{
     *     NetworkScopeId: string,
     *     Principal: string,
     *     PrincipalRegions: list<string>,
     *     State: 'ASSOCIATING'|'ASSOCIATED'|'FAILED'|'DISASSOCIATING'|'DISASSOCIATED'|'INACTIVE',
     *     StateReason?: NetworkScopePrincipalStateReason|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
