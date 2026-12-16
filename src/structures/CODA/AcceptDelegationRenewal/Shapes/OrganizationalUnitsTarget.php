<?php

namespace Sunaoka\Aws\Structures\CODA\AcceptDelegationRenewal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ManagementAccountId
 * @property list<string> $OrganizationalUnitIds
 */
class OrganizationalUnitsTarget extends Shape
{
    /**
     * @param array{
     *     ManagementAccountId: string,
     *     OrganizationalUnitIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
