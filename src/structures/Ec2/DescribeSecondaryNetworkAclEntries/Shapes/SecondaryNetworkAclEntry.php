<?php

namespace Sunaoka\Aws\Structures\Ec2\DescribeSecondaryNetworkAclEntries\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SecondaryNetworkAclId
 * @property int|null $RuleNumber
 * @property int|null $Protocol
 * @property SecondaryNetworkAclEntryPortRange|null $PortRange
 * @property SecondaryNetworkAclEntryIcmpTypeCode|null $IcmpTypeCode
 * @property string|null $Ipv4CidrBlock
 * @property string|null $Ipv6CidrBlock
 * @property 'ingress'|'egress'|null $Direction
 * @property 'allow'|'deny'|null $Action
 * @property string|null $OwnerId
 */
class SecondaryNetworkAclEntry extends Shape
{
    /**
     * @param array{
     *     SecondaryNetworkAclId?: string|null,
     *     RuleNumber?: int|null,
     *     Protocol?: int|null,
     *     PortRange?: SecondaryNetworkAclEntryPortRange|null,
     *     IcmpTypeCode?: SecondaryNetworkAclEntryIcmpTypeCode|null,
     *     Ipv4CidrBlock?: string|null,
     *     Ipv6CidrBlock?: string|null,
     *     Direction?: 'ingress'|'egress'|null,
     *     Action?: 'allow'|'deny'|null,
     *     OwnerId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
