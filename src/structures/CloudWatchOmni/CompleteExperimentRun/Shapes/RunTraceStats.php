<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PENDING'|'AVAILABLE'|'UNAVAILABLE' $status
 * @property 'NO_TRACES'|'SPANS_NOT_FOUND'|'ACCESS_DENIED'|'SCAN_LIMIT'|'QUERY_FAILED'|'INTERNAL_ERROR'|null $statusReason
 * @property int<0, 1000>|null $casesRead
 * @property bool|null $sampled
 * @property int<0, 1000>|null $casesWithSpans
 * @property list<TraceAttributeStats>|null $attributes
 * @property list<TraceMetricStats>|null $metrics
 * @property \Aws\Api\DateTimeResult|null $computedAt
 */
class RunTraceStats extends Shape
{
    /**
     * @param array{
     *     status: 'PENDING'|'AVAILABLE'|'UNAVAILABLE',
     *     statusReason?: 'NO_TRACES'|'SPANS_NOT_FOUND'|'ACCESS_DENIED'|'SCAN_LIMIT'|'QUERY_FAILED'|'INTERNAL_ERROR'|null,
     *     casesRead?: int<0, 1000>|null,
     *     sampled?: bool|null,
     *     casesWithSpans?: int<0, 1000>|null,
     *     attributes?: list<TraceAttributeStats>|null,
     *     metrics?: list<TraceMetricStats>|null,
     *     computedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
