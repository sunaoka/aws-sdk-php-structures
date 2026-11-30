<?php

namespace Sunaoka\Aws\Structures\Ec2\DeleteSecondaryNetworkAclEntries\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ingress'|'egress'|null $Direction
 * @property int|null $RuleNumber
 */
class SecondaryNetworkAclEntryKeyRequest extends Shape
{
    /**
     * @param array{
     *     Direction?: 'ingress'|'egress'|null,
     *     RuleNumber?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
