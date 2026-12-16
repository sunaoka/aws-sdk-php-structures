<?php

namespace Sunaoka\Aws\Structures\CODA\RejectDelegationRenewal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Account
 * @property OrganizationTarget|null $Organization
 * @property OrganizationalUnitsTarget|null $OrganizationalUnits
 */
class DelegationTarget extends Shape
{
    /**
     * @param array{
     *     Account?: string|null,
     *     Organization?: OrganizationTarget|null,
     *     OrganizationalUnits?: OrganizationalUnitsTarget|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
