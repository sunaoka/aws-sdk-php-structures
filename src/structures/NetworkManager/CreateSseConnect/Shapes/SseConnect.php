<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnect\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SseConnectId
 * @property string|null $SseConnectArn
 * @property string|null $Description
 * @property list<SseConnectSseRegion>|null $SseRegions
 * @property list<SseConnectAttachmentRegion>|null $AttachmentRegions
 * @property string|null $SseVendor
 * @property 'CREATING'|'AVAILABLE'|'UPDATING'|'FAILED'|'DELETING'|'DELETED'|null $State
 * @property 'PENDING'|'LINKED'|'NOT_LINKED'|null $PartnerLinkStatus
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property list<Tag>|null $Tags
 */
class SseConnect extends Shape
{
    /**
     * @param array{
     *     SseConnectId?: string|null,
     *     SseConnectArn?: string|null,
     *     Description?: string|null,
     *     SseRegions?: list<SseConnectSseRegion>|null,
     *     AttachmentRegions?: list<SseConnectAttachmentRegion>|null,
     *     SseVendor?: string|null,
     *     State?: 'CREATING'|'AVAILABLE'|'UPDATING'|'FAILED'|'DELETING'|'DELETED'|null,
     *     PartnerLinkStatus?: 'PENDING'|'LINKED'|'NOT_LINKED'|null,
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
