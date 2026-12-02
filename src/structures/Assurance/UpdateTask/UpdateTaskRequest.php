<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string|null $assessmentId
 * @property string $taskId
 * @property 'OPEN'|'PENDING'|'COMPLETED'|'CANCELLED'|null $status
 * @property \Aws\Api\DateTimeResult|null $dueAt
 * @property 'HIGH'|'MEDIUM'|'LOW'|null $priority
 */
class UpdateTaskRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     assessmentId?: string|null,
     *     taskId: string,
     *     status?: 'OPEN'|'PENDING'|'COMPLETED'|'CANCELLED'|null,
     *     dueAt?: \Aws\Api\DateTimeResult|null,
     *     priority?: 'HIGH'|'MEDIUM'|'LOW'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
