<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DisassociateNetworkScopePrincipal;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $NetworkScopeId
 * @property string $Principal
 * @property 'ASSOCIATING'|'ASSOCIATED'|'FAILED'|'DISASSOCIATING'|'DISASSOCIATED'|'INACTIVE' $State
 * @property Shapes\NetworkScopePrincipalStateReason|null $StateReason
 */
class DisassociateNetworkScopePrincipalResponse extends Response
{
}
