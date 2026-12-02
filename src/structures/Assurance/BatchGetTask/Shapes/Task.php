<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environment
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $taskId
 * @property string $title
 * @property string|null $description
 * @property 'OPEN'|'PENDING'|'COMPLETED'|'CANCELLED' $status
 * @property string|null $createdBy
 * @property \Aws\Api\DateTimeResult|null $dueAt
 * @property 'HIGH'|'MEDIUM'|'LOW'|null $priority
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class Task extends Shape
{
    /**
     * @param array{
     *     environment: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     taskId: string,
     *     title: string,
     *     description?: string|null,
     *     status: 'OPEN'|'PENDING'|'COMPLETED'|'CANCELLED',
     *     createdBy?: string|null,
     *     dueAt?: \Aws\Api\DateTimeResult|null,
     *     priority?: 'HIGH'|'MEDIUM'|'LOW'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
