<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetNetworkScope;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkScopeId
 */
class GetNetworkScopeRequest extends Request
{
    /**
     * @param array{NetworkScopeId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
