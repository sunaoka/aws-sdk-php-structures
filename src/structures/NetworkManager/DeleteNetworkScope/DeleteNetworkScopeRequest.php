<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DeleteNetworkScope;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkScopeId
 */
class DeleteNetworkScopeRequest extends Request
{
    /**
     * @param array{NetworkScopeId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
