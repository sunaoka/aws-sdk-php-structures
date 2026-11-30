<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListWorkspaceEnforcedPolicies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property 'SELF'|'AMAZON' $Owner
 */
class WorkspaceEnforcedPolicyListSummary extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Owner: 'SELF'|'AMAZON'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
