<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $networkInterfaceId
 * @property string|null $subnetId
 * @property string|null $privateIpAddress
 * @property string|null $availabilityZone
 * @property string|null $ipv6Address
 */
class NetworkInterface extends Shape
{
    /**
     * @param array{
     *     networkInterfaceId?: string|null,
     *     subnetId?: string|null,
     *     privateIpAddress?: string|null,
     *     availabilityZone?: string|null,
     *     ipv6Address?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
