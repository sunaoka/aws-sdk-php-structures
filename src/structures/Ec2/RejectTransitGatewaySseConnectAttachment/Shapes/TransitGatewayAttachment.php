<?php

namespace Sunaoka\Aws\Structures\Ec2\RejectTransitGatewaySseConnectAttachment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $TransitGatewayAttachmentId
 * @property string|null $TransitGatewayId
 * @property string|null $TransitGatewayOwnerId
 * @property string|null $ResourceOwnerId
 * @property 'vpc'|'vpn'|'vpn-concentrator'|'direct-connect-gateway'|'connect'|'peering'|'tgw-peering'|'network-function'|'client-vpn'|'sse-connect'|null $ResourceType
 * @property string|null $ResourceId
 * @property 'initiating'|'initiatingRequest'|'pendingAcceptance'|'rollingBack'|'pending'|'available'|'modifying'|'deleting'|'deleted'|'failed'|'rejected'|'rejecting'|'failing'|null $State
 * @property TransitGatewayAttachmentAssociation|null $Association
 * @property \Aws\Api\DateTimeResult|null $CreationTime
 * @property list<Tag>|null $Tags
 * @property 'enabled'|'disabled'|'enabling'|'disabling'|null $NatGatewaySupport
 */
class TransitGatewayAttachment extends Shape
{
    /**
     * @param array{
     *     TransitGatewayAttachmentId?: string|null,
     *     TransitGatewayId?: string|null,
     *     TransitGatewayOwnerId?: string|null,
     *     ResourceOwnerId?: string|null,
     *     ResourceType?: 'vpc'|'vpn'|'vpn-concentrator'|'direct-connect-gateway'|'connect'|'peering'|'tgw-peering'|'network-function'|'client-vpn'|'sse-connect'|null,
     *     ResourceId?: string|null,
     *     State?: 'initiating'|'initiatingRequest'|'pendingAcceptance'|'rollingBack'|'pending'|'available'|'modifying'|'deleting'|'deleted'|'failed'|'rejected'|'rejecting'|'failing'|null,
     *     Association?: TransitGatewayAttachmentAssociation|null,
     *     CreationTime?: \Aws\Api\DateTimeResult|null,
     *     Tags?: list<Tag>|null,
     *     NatGatewaySupport?: 'enabled'|'disabled'|'enabling'|'disabling'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
