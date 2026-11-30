<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateLaunchTemplateVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property bool|null $DeleteOnTermination
 * @property int|null $DeviceIndex
 * @property list<SecondaryInterfacePrivateIpAddressSpecificationRequest>|null $PrivateIpAddresses
 * @property int|null $PrivateIpAddressCount
 * @property string|null $SecondarySubnetId
 * @property 'secondary'|null $InterfaceType
 * @property int|null $NetworkCardIndex
 * @property list<LaunchTemplateSecondaryInterfaceIpv6AddressRequest>|null $Ipv6Addresses
 * @property int|null $Ipv6AddressCount
 * @property int|null $EnaQueueCount
 * @property 'access'|null $VlanMode
 */
class LaunchTemplateInstanceSecondaryInterfaceSpecificationRequest extends Shape
{
    /**
     * @param array{
     *     DeleteOnTermination?: bool|null,
     *     DeviceIndex?: int|null,
     *     PrivateIpAddresses?: list<SecondaryInterfacePrivateIpAddressSpecificationRequest>|null,
     *     PrivateIpAddressCount?: int|null,
     *     SecondarySubnetId?: string|null,
     *     InterfaceType?: 'secondary'|null,
     *     NetworkCardIndex?: int|null,
     *     Ipv6Addresses?: list<LaunchTemplateSecondaryInterfaceIpv6AddressRequest>|null,
     *     Ipv6AddressCount?: int|null,
     *     EnaQueueCount?: int|null,
     *     VlanMode?: 'access'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
