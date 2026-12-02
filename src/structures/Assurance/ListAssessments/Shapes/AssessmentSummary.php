<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $assessmentId
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $project
 * @property 'SCHEDULED'|'IN_PROGRESS'|'NEEDS_ATTENTION'|'FINISHED'|'NOT_APPLICABLE'|'ERROR'|'USER_ERROR'|null $status
 * @property float|null $outcomePercentage
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 * @property 'SCHEDULE'|'DETECTED_CHANGE'|'USER_ACTION'|null $trigger
 */
class AssessmentSummary extends Shape
{
    /**
     * @param array{
     *     assessmentId: string,
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     project: string,
     *     status?: 'SCHEDULED'|'IN_PROGRESS'|'NEEDS_ATTENTION'|'FINISHED'|'NOT_APPLICABLE'|'ERROR'|'USER_ERROR'|null,
     *     outcomePercentage?: float|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt?: \Aws\Api\DateTimeResult|null,
     *     trigger?: 'SCHEDULE'|'DETECTED_CHANGE'|'USER_ACTION'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
