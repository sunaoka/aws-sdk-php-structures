<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SseRouteSseDestination|null $SseDestination
 * @property SseRouteTransitGatewayDestination|null $TransitGatewayDestination
 * @property SseRouteCoreNetworkDestination|null $CoreNetworkDestination
 */
class SseConnectRouteDestination extends Shape
{
    /**
     * @param array{
     *     SseDestination?: SseRouteSseDestination|null,
     *     TransitGatewayDestination?: SseRouteTransitGatewayDestination|null,
     *     CoreNetworkDestination?: SseRouteCoreNetworkDestination|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
