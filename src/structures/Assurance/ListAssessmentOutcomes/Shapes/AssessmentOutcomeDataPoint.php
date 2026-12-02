<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentOutcomes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult $timestamp
 * @property list<AssessmentOutcomeEntry> $outcomes
 */
class AssessmentOutcomeDataPoint extends Shape
{
    /**
     * @param array{
     *     timestamp: \Aws\Api\DateTimeResult,
     *     outcomes: list<AssessmentOutcomeEntry>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
