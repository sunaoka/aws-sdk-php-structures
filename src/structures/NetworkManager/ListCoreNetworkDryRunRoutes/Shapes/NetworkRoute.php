<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListCoreNetworkDryRunRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DestinationCidrBlock
 * @property list<NetworkRouteDestination>|null $Destinations
 * @property string|null $PrefixListId
 * @property 'ACTIVE'|'BLACKHOLE'|'PENDING_DEPLOYMENT'|null $State
 * @property 'PROPAGATED'|'STATIC'|'SYSTEM'|null $Type
 * @property bool|null $IsOverlappingRoute
 * @property 'ADDED'|'REMOVED'|'UPDATED'|'NO_CHANGES'|null $DryRunChangeState
 */
class NetworkRoute extends Shape
{
    /**
     * @param array{
     *     DestinationCidrBlock?: string|null,
     *     Destinations?: list<NetworkRouteDestination>|null,
     *     PrefixListId?: string|null,
     *     State?: 'ACTIVE'|'BLACKHOLE'|'PENDING_DEPLOYMENT'|null,
     *     Type?: 'PROPAGATED'|'STATIC'|'SYSTEM'|null,
     *     IsOverlappingRoute?: bool|null,
     *     DryRunChangeState?: 'ADDED'|'REMOVED'|'UPDATED'|'NO_CHANGES'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
