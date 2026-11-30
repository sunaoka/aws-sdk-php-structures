<?php

namespace Sunaoka\Aws\Structures\Ec2\RunInstances\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $DeleteOnTermination
 * @property int|null $DeviceIndex
 * @property list<InstanceSecondaryInterfacePrivateIpAddressRequest>|null $PrivateIpAddresses
 * @property int|null $PrivateIpAddressCount
 * @property list<InstanceSecondaryInterfaceIpv6AddressRequest>|null $Ipv6Addresses
 * @property int|null $Ipv6AddressCount
 * @property string|null $SecondarySubnetId
 * @property 'secondary'|null $InterfaceType
 * @property int|null $NetworkCardIndex
 * @property int|null $EnaQueueCount
 * @property 'access'|null $VlanMode
 */
class InstanceSecondaryInterfaceSpecificationRequest extends Shape
{
    /**
     * @param array{
     *     DeleteOnTermination?: bool|null,
     *     DeviceIndex?: int|null,
     *     PrivateIpAddresses?: list<InstanceSecondaryInterfacePrivateIpAddressRequest>|null,
     *     PrivateIpAddressCount?: int|null,
     *     Ipv6Addresses?: list<InstanceSecondaryInterfaceIpv6AddressRequest>|null,
     *     Ipv6AddressCount?: int|null,
     *     SecondarySubnetId?: string|null,
     *     InterfaceType?: 'secondary'|null,
     *     NetworkCardIndex?: int|null,
     *     EnaQueueCount?: int|null,
     *     VlanMode?: 'access'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
