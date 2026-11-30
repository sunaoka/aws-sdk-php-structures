<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryNetworkAcls\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SecondaryNetworkAclId
 * @property string|null $SecondaryNetworkAclArn
 * @property string|null $SecondaryNetworkId
 * @property string|null $OwnerId
 * @property string|null $AvailabilityZoneId
 * @property string|null $AvailabilityZone
 * @property 'ipv4'|'ipv6'|null $AddressType
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'update-in-progress'|'update-complete'|'update-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<Tag>|null $Tags
 */
class SecondaryNetworkAcl extends Shape
{
    /**
     * @param array{
     *     SecondaryNetworkAclId?: string|null,
     *     SecondaryNetworkAclArn?: string|null,
     *     SecondaryNetworkId?: string|null,
     *     OwnerId?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     AvailabilityZone?: string|null,
     *     AddressType?: 'ipv4'|'ipv6'|null,
     *     State?: 'create-in-progress'|'create-complete'|'create-failed'|'update-in-progress'|'update-complete'|'update-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null,
     *     StateReason?: string|null,
     *     Tags?: list<Tag>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
