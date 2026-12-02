<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'OPEN'|'MERGED'|'CLOSED' $state
 * @property \Aws\Api\DateTimeResult|null $mergedAt
 * @property \Aws\Api\DateTimeResult|null $closedAt
 * @property \Aws\Api\DateTimeResult $checkedAt
 */
class DeliveredChangeRequest extends Shape
{
    /**
     * @param array{
     *     state: 'OPEN'|'MERGED'|'CLOSED',
     *     mergedAt?: \Aws\Api\DateTimeResult|null,
     *     closedAt?: \Aws\Api\DateTimeResult|null,
     *     checkedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
