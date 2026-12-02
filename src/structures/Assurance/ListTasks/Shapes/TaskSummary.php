<?php

namespace Sunaoka\Aws\Structures\Assurance\ListTasks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environment
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $taskId
 * @property string $title
 * @property 'OPEN'|'PENDING'|'COMPLETED'|'CANCELLED' $status
 * @property string|null $createdBy
 * @property string|null $assessmentId
 * @property \Aws\Api\DateTimeResult|null $dueAt
 * @property 'HIGH'|'MEDIUM'|'LOW'|null $priority
 */
class TaskSummary extends Shape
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
     *     status: 'OPEN'|'PENDING'|'COMPLETED'|'CANCELLED',
     *     createdBy?: string|null,
     *     assessmentId?: string|null,
     *     dueAt?: \Aws\Api\DateTimeResult|null,
     *     priority?: 'HIGH'|'MEDIUM'|'LOW'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
