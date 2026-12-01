<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListModelMonitorExecutions\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult $ScheduledAt
 * @property 'Pending'|'InProgress'|'Completed'|'Failed'|'Stopping'|'Stopped' $Status
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 * @property \Aws\Api\DateTimeResult|null $EndedAt
 * @property int<0, max>|null $TracesSampled
 * @property 'NoTraffic'|'MostlyUnparsable'|'SpansMissingTraceId'|'NoUsableSpans'|'TracesIncomplete'|'SamplingExcludedAll'|'AllUnevaluable'|'TraceFormatNotSupported'|null $ReasonCode
 */
class ModelMonitorExecutionSummary extends Shape
{
    /**
     * @param array{
     *     ScheduledAt: \Aws\Api\DateTimeResult,
     *     Status: 'Pending'|'InProgress'|'Completed'|'Failed'|'Stopping'|'Stopped',
     *     StartedAt?: \Aws\Api\DateTimeResult|null,
     *     EndedAt?: \Aws\Api\DateTimeResult|null,
     *     TracesSampled?: int<0, max>|null,
     *     ReasonCode?: 'NoTraffic'|'MostlyUnparsable'|'SpansMissingTraceId'|'NoUsableSpans'|'TracesIncomplete'|'SamplingExcludedAll'|'AllUnevaluable'|'TraceFormatNotSupported'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
