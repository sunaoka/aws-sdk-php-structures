<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SseConnectCoreNetworkAttachmentId
 */
class SseRouteCoreNetworkDestination extends Shape
{
    /**
     * @param array{SseConnectCoreNetworkAttachmentId?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
