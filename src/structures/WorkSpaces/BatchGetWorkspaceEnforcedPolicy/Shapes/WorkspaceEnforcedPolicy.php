<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetWorkspaceEnforcedPolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string $PolicyBody
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property 'SELF'|'AMAZON' $Owner
 */
class WorkspaceEnforcedPolicy extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     PolicyBody: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     Owner: 'SELF'|'AMAZON'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
