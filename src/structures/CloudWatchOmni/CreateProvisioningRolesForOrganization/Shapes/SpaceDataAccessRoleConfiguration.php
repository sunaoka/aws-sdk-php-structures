<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateProvisioningRolesForOrganization\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'MODEL_INFERENCE'|'DEVOPS_AGENT'|'AWS_INTEGRATION'>|null $includePolicies
 */
class SpaceDataAccessRoleConfiguration extends Shape
{
    /**
     * @param array{includePolicies?: list<'MODEL_INFERENCE'|'DEVOPS_AGENT'|'AWS_INTEGRATION'>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
