<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnect\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $RegionName
 * @property 'HEALTHY'|'UNHEALTHY'|null $PeerHealthStatus
 */
class SseConnectSseRegion extends Shape
{
    /**
     * @param array{
     *     RegionName?: string|null,
     *     PeerHealthStatus?: 'HEALTHY'|'UNHEALTHY'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
