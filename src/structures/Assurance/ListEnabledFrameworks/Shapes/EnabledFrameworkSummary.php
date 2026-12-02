<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnabledFrameworks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $framework
 * @property string|null $frameworkVersion
 * @property 'SCHEDULED'|'CONTINUOUS'|null $assessmentMode
 * @property string|null $project
 * @property 'MANAGED'|'CUSTOM'|null $type
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class EnabledFrameworkSummary extends Shape
{
    /**
     * @param array{
     *     framework?: string|null,
     *     frameworkVersion?: string|null,
     *     assessmentMode?: 'SCHEDULED'|'CONTINUOUS'|null,
     *     project?: string|null,
     *     type?: 'MANAGED'|'CUSTOM'|null,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
