<?php

namespace Sunaoka\Aws\Structures\Ec2\DisableTransitGatewayRouteTablePropagation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $TransitGatewayAttachmentId
 * @property string|null $ResourceId
 * @property 'vpc'|'vpn'|'vpn-concentrator'|'direct-connect-gateway'|'connect'|'peering'|'tgw-peering'|'network-function'|'client-vpn'|'sse-connect'|null $ResourceType
 * @property string|null $TransitGatewayRouteTableId
 * @property 'enabling'|'enabled'|'disabling'|'disabled'|null $State
 * @property string|null $TransitGatewayRouteTableAnnouncementId
 */
class TransitGatewayPropagation extends Shape
{
    /**
     * @param array{
     *     TransitGatewayAttachmentId?: string|null,
     *     ResourceId?: string|null,
     *     ResourceType?: 'vpc'|'vpn'|'vpn-concentrator'|'direct-connect-gateway'|'connect'|'peering'|'tgw-peering'|'network-function'|'client-vpn'|'sse-connect'|null,
     *     TransitGatewayRouteTableId?: string|null,
     *     State?: 'enabling'|'enabled'|'disabling'|'disabled'|null,
     *     TransitGatewayRouteTableAnnouncementId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
