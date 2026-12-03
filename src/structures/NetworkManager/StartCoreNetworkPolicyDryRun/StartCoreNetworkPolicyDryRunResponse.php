<?php

namespace Sunaoka\Aws\Structures\NetworkManager\StartCoreNetworkPolicyDryRun;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $CoreNetworkId
 * @property int|null $PolicyVersionId
 * @property 'PENDING'|'AVAILABLE'|'STALE'|'FAILED'|null $DryRunState
 */
class StartCoreNetworkPolicyDryRunResponse extends Response
{
}
