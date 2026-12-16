<?php

namespace Sunaoka\Aws\Structures\CODA\AcceptDelegationRenewal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ManagementAccountId
 */
class OrganizationTarget extends Shape
{
    /**
     * @param array{ManagementAccountId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
