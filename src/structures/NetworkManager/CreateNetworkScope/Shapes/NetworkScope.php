<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateNetworkScope\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $NetworkScopeId
 * @property string $NetworkScopeArn
 * @property string $Name
 * @property 'ACCOUNTS'|'ORGANIZATIONS' $AccessMode
 * @property list<string> $NetworkScopeRegions
 * @property 'PENDING'|'AVAILABLE'|'UPDATING'|'DELETING'|'DELETED'|'FAILED' $State
 * @property NetworkScopeStateReason|null $StateReason
 * @property \Aws\Api\DateTimeResult $CreatedAt
 */
class NetworkScope extends Shape
{
    /**
     * @param array{
     *     NetworkScopeId: string,
     *     NetworkScopeArn: string,
     *     Name: string,
     *     AccessMode: 'ACCOUNTS'|'ORGANIZATIONS',
     *     NetworkScopeRegions: list<string>,
     *     State: 'PENDING'|'AVAILABLE'|'UPDATING'|'DELETING'|'DELETED'|'FAILED',
     *     StateReason?: NetworkScopeStateReason|null,
     *     CreatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
