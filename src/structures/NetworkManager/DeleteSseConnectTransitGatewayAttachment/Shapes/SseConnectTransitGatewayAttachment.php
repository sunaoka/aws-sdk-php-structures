<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DeleteSseConnectTransitGatewayAttachment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SseConnectTransitGatewayAttachmentId
 * @property string|null $SseConnectTransitGatewayAttachmentArn
 * @property string|null $SseConnectId
 * @property string|null $OwnerAccountId
 * @property string|null $TransitGatewayArn
 * @property string|null $TransitGatewayAttachmentId
 * @property 'CREATING'|'PENDING_ATTACHMENT_ACCEPTANCE'|'AVAILABLE'|'UPDATING'|'FAILED'|'REJECTED'|'DELETING'|'DELETED'|null $State
 * @property SseConnectTransitGatewayAttachmentStateReason|null $StateReason
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property list<Tag>|null $Tags
 */
class SseConnectTransitGatewayAttachment extends Shape
{
    /**
     * @param array{
     *     SseConnectTransitGatewayAttachmentId?: string|null,
     *     SseConnectTransitGatewayAttachmentArn?: string|null,
     *     SseConnectId?: string|null,
     *     OwnerAccountId?: string|null,
     *     TransitGatewayArn?: string|null,
     *     TransitGatewayAttachmentId?: string|null,
     *     State?: 'CREATING'|'PENDING_ATTACHMENT_ACCEPTANCE'|'AVAILABLE'|'UPDATING'|'FAILED'|'REJECTED'|'DELETING'|'DELETED'|null,
     *     StateReason?: SseConnectTransitGatewayAttachmentStateReason|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null,
     *     Tags?: list<Tag>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
