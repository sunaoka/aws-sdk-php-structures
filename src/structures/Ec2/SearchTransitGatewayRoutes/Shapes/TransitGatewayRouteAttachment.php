<?php

namespace Sunaoka\Aws\Structures\Ec2\SearchTransitGatewayRoutes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $ResourceId
 * @property string|null $TransitGatewayAttachmentId
 * @property 'vpc'|'vpn'|'vpn-concentrator'|'direct-connect-gateway'|'connect'|'peering'|'tgw-peering'|'network-function'|'client-vpn'|'sse-connect'|null $ResourceType
 */
class TransitGatewayRouteAttachment extends Shape
{
    /**
     * @param array{
     *     ResourceId?: string|null,
     *     TransitGatewayAttachmentId?: string|null,
     *     ResourceType?: 'vpc'|'vpn'|'vpn-concentrator'|'direct-connect-gateway'|'connect'|'peering'|'tgw-peering'|'network-function'|'client-vpn'|'sse-connect'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
