<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnectTransitGatewayAttachment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'TRANSIT_GATEWAY_OWNER_REJECTED'|null $Code
 * @property string|null $Message
 */
class SseConnectTransitGatewayAttachmentStateReason extends Shape
{
    /**
     * @param array{
     *     Code?: 'TRANSIT_GATEWAY_OWNER_REJECTED'|null,
     *     Message?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
