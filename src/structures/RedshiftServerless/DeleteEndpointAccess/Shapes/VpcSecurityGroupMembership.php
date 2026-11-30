<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteEndpointAccess\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $vpcSecurityGroupId
 * @property string|null $status
 */
class VpcSecurityGroupMembership extends Shape
{
    /**
     * @param array{
     *     vpcSecurityGroupId?: string|null,
     *     status?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
