<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetControl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MANAGED'|'CUSTOM' $type
 * @property string|null $framework
 * @property string|null $controlId
 * @property string|null $frameworkVersion
 * @property string|null $groupId
 * @property string|null $title
 * @property string|null $description
 * @property list<Requirement>|null $requirements
 * @property list<string>|null $controlIntents
 * @property 'automated-scan'|'document'|'hybrid'|null $workflowType
 * @property 'ACTIVE'|'PENDING'|'PRE_PROD'|null $status
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class Control extends Shape
{
    /**
     * @param array{
     *     type: 'MANAGED'|'CUSTOM',
     *     framework?: string|null,
     *     controlId?: string|null,
     *     frameworkVersion?: string|null,
     *     groupId?: string|null,
     *     title?: string|null,
     *     description?: string|null,
     *     requirements?: list<Requirement>|null,
     *     controlIntents?: list<string>|null,
     *     workflowType?: 'automated-scan'|'document'|'hybrid'|null,
     *     status?: 'ACTIVE'|'PENDING'|'PRE_PROD'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
