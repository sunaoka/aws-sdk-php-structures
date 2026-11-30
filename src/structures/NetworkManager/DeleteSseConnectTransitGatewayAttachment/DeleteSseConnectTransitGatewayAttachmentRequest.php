<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DeleteSseConnectTransitGatewayAttachment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SseConnectTransitGatewayAttachmentId
 * @property bool|null $DryRun
 */
class DeleteSseConnectTransitGatewayAttachmentRequest extends Request
{
    /**
     * @param array{
     *     SseConnectTransitGatewayAttachmentId: string,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
