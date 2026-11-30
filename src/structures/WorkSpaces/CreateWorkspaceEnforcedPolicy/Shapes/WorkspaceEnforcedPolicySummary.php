<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateWorkspaceEnforcedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property 'SELF'|'AMAZON' $Owner
 */
class WorkspaceEnforcedPolicySummary extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     Owner: 'SELF'|'AMAZON'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
