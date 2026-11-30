<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SseRegion
 * @property string|null $SseVendor
 * @property 'SNAT'|'DEFAULT'|null $SseRouteType
 */
class SseRouteSseDestination extends Shape
{
    /**
     * @param array{
     *     SseRegion?: string|null,
     *     SseVendor?: string|null,
     *     SseRouteType?: 'SNAT'|'DEFAULT'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
