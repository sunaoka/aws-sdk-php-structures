<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DestinationCidrBlock
 * @property list<SseConnectRouteDestination>|null $Destinations
 * @property 'SSE'|'ATTACHED_NETWORK'|null $Source
 */
class SseConnectRoute extends Shape
{
    /**
     * @param array{
     *     DestinationCidrBlock?: string|null,
     *     Destinations?: list<SseConnectRouteDestination>|null,
     *     Source?: 'SSE'|'ATTACHED_NETWORK'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
