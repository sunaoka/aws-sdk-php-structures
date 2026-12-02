<?php

namespace Sunaoka\Aws\Structures\Assurance\ListPermissionSetAssignments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $assignmentId
 * @property 'USER'|'GROUP' $principalType
 * @property string $principalId
 * @property string $permissionSetId
 * @property 'ENVIRONMENT'|'PROJECT'|null $scopeType
 * @property string|null $scopeId
 * @property \Aws\Api\DateTimeResult $createdAt
 */
class PermissionSetAssignment extends Shape
{
    /**
     * @param array{
     *     assignmentId: string,
     *     principalType: 'USER'|'GROUP',
     *     principalId: string,
     *     permissionSetId: string,
     *     scopeType?: 'ENVIRONMENT'|'PROJECT'|null,
     *     scopeId?: string|null,
     *     createdAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
