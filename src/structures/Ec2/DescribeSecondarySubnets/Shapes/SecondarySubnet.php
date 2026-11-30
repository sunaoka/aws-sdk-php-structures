<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondarySubnets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SecondarySubnetId
 * @property string|null $SecondarySubnetArn
 * @property string|null $SecondaryNetworkId
 * @property 'rdma'|'virtual-edge'|null $SecondaryNetworkType
 * @property string|null $OwnerId
 * @property string|null $AvailabilityZoneId
 * @property string|null $AvailabilityZone
 * @property list<SecondarySubnetIpv4CidrBlockAssociation>|null $Ipv4CidrBlockAssociations
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<Tag>|null $Tags
 * @property list<SecondarySubnetIpv6CidrBlockAssociation>|null $Ipv6CidrBlockAssociations
 */
class SecondarySubnet extends Shape
{
    /**
     * @param array{
     *     SecondarySubnetId?: string|null,
     *     SecondarySubnetArn?: string|null,
     *     SecondaryNetworkId?: string|null,
     *     SecondaryNetworkType?: 'rdma'|'virtual-edge'|null,
     *     OwnerId?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     AvailabilityZone?: string|null,
     *     Ipv4CidrBlockAssociations?: list<SecondarySubnetIpv4CidrBlockAssociation>|null,
     *     State?: 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null,
     *     StateReason?: string|null,
     *     Tags?: list<Tag>|null,
     *     Ipv6CidrBlockAssociations?: list<SecondarySubnetIpv6CidrBlockAssociation>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
