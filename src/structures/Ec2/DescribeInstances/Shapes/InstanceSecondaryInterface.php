<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeInstances\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property InstanceSecondaryInterfaceAttachment|null $Attachment
 * @property string|null $MacAddress
 * @property string|null $SecondaryInterfaceId
 * @property string|null $OwnerId
 * @property list<InstanceSecondaryInterfacePrivateIpAddress>|null $PrivateIpAddresses
 * @property bool|null $SourceDestCheck
 * @property 'available'|'in-use'|null $Status
 * @property string|null $SecondarySubnetId
 * @property string|null $SecondaryNetworkId
 * @property 'secondary'|null $InterfaceType
 * @property list<InstanceSecondaryInterfaceIpv6Address>|null $Ipv6Addresses
 * @property 'access'|null $VlanMode
 */
class InstanceSecondaryInterface extends Shape
{
    /**
     * @param array{
     *     Attachment?: InstanceSecondaryInterfaceAttachment|null,
     *     MacAddress?: string|null,
     *     SecondaryInterfaceId?: string|null,
     *     OwnerId?: string|null,
     *     PrivateIpAddresses?: list<InstanceSecondaryInterfacePrivateIpAddress>|null,
     *     SourceDestCheck?: bool|null,
     *     Status?: 'available'|'in-use'|null,
     *     SecondarySubnetId?: string|null,
     *     SecondaryNetworkId?: string|null,
     *     InterfaceType?: 'secondary'|null,
     *     Ipv6Addresses?: list<InstanceSecondaryInterfaceIpv6Address>|null,
     *     VlanMode?: 'access'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
