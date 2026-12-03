<?php

namespace Sunaoka\Aws\Structures\NetworkManager\StartCoreNetworkPolicyDryRun;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CoreNetworkId
 * @property int $PolicyVersionId
 * @property string|null $ClientToken
 */
class StartCoreNetworkPolicyDryRunRequest extends Request
{
    /**
     * @param array{
     *     CoreNetworkId: string,
     *     PolicyVersionId: int,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
