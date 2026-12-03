<?php

namespace Sunaoka\Aws\Structures\NetworkManager\UpdateNetworkScope;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $NetworkScopeId
 * @property string|null $Name
 * @property list<string>|null $NetworkScopeRegions
 */
class UpdateNetworkScopeRequest extends Request
{
    /**
     * @param array{
     *     NetworkScopeId: string,
     *     Name?: string|null,
     *     NetworkScopeRegions?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
