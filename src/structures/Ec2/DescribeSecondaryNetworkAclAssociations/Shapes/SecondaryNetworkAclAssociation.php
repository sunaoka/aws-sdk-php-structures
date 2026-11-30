<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryNetworkAclAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SecondaryNetworkAclAssociationId
 * @property string|null $SecondaryNetworkAclAssociationArn
 * @property string|null $SecondaryNetworkAclId
 * @property string|null $SecondarySubnetId
 * @property string|null $OwnerId
 * @property string|null $AvailabilityZoneId
 * @property string|null $AvailabilityZone
 * @property 'create-in-progress'|'create-complete'|'create-failed'|'update-in-progress'|'update-complete'|'update-failed'|'delete-in-progress'|'delete-complete'|'delete-failed'|null $State
 * @property string|null $StateReason
 * @property list<Tag>|null $Tags
 */
class SecondaryNetworkAclAssociation extends Shape
{
    /**
     * @param array{
     *     SecondaryNetworkAclAssociationId?: string|null,
     *     SecondaryNetworkAclAssociationArn?: string|null,
     *     SecondaryNetworkAclId?: string|null,
     *     SecondarySubnetId?: string|null,
     *     OwnerId?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     AvailabilityZone?: string|null,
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
