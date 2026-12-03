<?php

namespace Sunaoka\Aws\Structures\NetworkManager\AssociateNetworkScopePrincipal;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $NetworkScopeId
 * @property string $Principal
 * @property list<string> $PrincipalRegions
 * @property 'ASSOCIATING'|'ASSOCIATED'|'FAILED'|'DISASSOCIATING'|'DISASSOCIATED'|'INACTIVE' $State
 * @property Shapes\NetworkScopePrincipalStateReason|null $StateReason
 */
class AssociateNetworkScopePrincipalResponse extends Response
{
}
