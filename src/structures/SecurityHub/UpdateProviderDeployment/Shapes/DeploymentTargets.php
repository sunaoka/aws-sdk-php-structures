<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateProviderDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ALL_ACCOUNTS'|'ORGANIZATIONAL_UNITS' $TargetType
 * @property list<string> $OrganizationalUnitIds
 */
class DeploymentTargets extends Shape
{
    /**
     * @param array{
     *     TargetType: 'ALL_ACCOUNTS'|'ORGANIZATIONAL_UNITS',
     *     OrganizationalUnitIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
