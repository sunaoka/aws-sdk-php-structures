<?php

namespace Sunaoka\Aws\Structures\Ec2\CreateSecondaryNetworkAclEntries\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'allow'|'deny'|null $Action
 * @property 'ingress'|'egress'|null $Direction
 * @property SecondaryNetworkAclEntryIcmpTypeCodeRequest|null $IcmpTypeCode
 * @property string|null $Ipv4CidrBlock
 * @property string|null $Ipv6CidrBlock
 * @property SecondaryNetworkAclEntryPortRangeRequest|null $PortRange
 * @property int|null $Protocol
 * @property int|null $RuleNumber
 */
class SecondaryNetworkAclEntryRequest extends Shape
{
    /**
     * @param array{
     *     Action?: 'allow'|'deny'|null,
     *     Direction?: 'ingress'|'egress'|null,
     *     IcmpTypeCode?: SecondaryNetworkAclEntryIcmpTypeCodeRequest|null,
     *     Ipv4CidrBlock?: string|null,
     *     Ipv6CidrBlock?: string|null,
     *     PortRange?: SecondaryNetworkAclEntryPortRangeRequest|null,
     *     Protocol?: int|null,
     *     RuleNumber?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
