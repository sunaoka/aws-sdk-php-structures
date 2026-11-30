<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectTransitGatewayAttachment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseConnectTransitGatewayAttachmentId
 */
class GetSseConnectTransitGatewayAttachmentRequest extends Request
{
    /**
     * @param array{SseConnectTransitGatewayAttachmentId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
