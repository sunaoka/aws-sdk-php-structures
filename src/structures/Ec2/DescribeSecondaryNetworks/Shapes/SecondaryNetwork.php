<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryNetworks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SecondaryNetworkId
 * @property string|null $SecondaryNetworkArn
 * @property string|null $OwnerId
 * @property 'rdma'|'virtual-edge'|null $Type
 * @property 'access'|null $VlanMode
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<SecondaryNetworkIpv4CidrBlockAssociation>|null $Ipv4CidrBlockAssociations
 * @property list<Tag>|null $Tags
 * @property string|null $AvailabilityZone
 * @property string|null $AvailabilityZoneId
 * @property int|null $DefaultNativeVlan
 */
class SecondaryNetwork extends Shape
{
    /**
     * @param array{
     *     SecondaryNetworkId?: string|null,
     *     SecondaryNetworkArn?: string|null,
     *     OwnerId?: string|null,
     *     Type?: 'rdma'|'virtual-edge'|null,
     *     VlanMode?: 'access'|null,
     *     State?: 'create-in-progress'|'create-complete'|'create-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null,
     *     StateReason?: string|null,
     *     Ipv4CidrBlockAssociations?: list<SecondaryNetworkIpv4CidrBlockAssociation>|null,
     *     Tags?: list<Tag>|null,
     *     AvailabilityZone?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     DefaultNativeVlan?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
