<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SseConnectTransitGatewayAttachmentId
 */
class SseRouteTransitGatewayDestination extends Shape
{
    /**
     * @param array{SseConnectTransitGatewayAttachmentId?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
