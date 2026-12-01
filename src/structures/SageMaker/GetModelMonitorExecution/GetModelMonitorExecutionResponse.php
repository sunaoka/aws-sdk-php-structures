<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorExecution;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ModelMonitorConfigArn
 * @property string $ModelMonitorConfigName
 * @property int<1, max>|null $ConfigVersion
 * @property \Aws\Api\DateTimeResult $ScheduledAt
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 * @property \Aws\Api\DateTimeResult|null $EndedAt
 * @property 'Pending'|'InProgress'|'Completed'|'Failed'|'Stopping'|'Stopped' $Status
 * @property string|null $FailureReason
 * @property 'NoTraffic'|'MostlyUnparsable'|'SpansMissingTraceId'|'NoUsableSpans'|'TracesIncomplete'|'SamplingExcludedAll'|'AllUnevaluable'|'TraceFormatNotSupported'|null $ReasonCode
 * @property int<0, max>|null $TracesRead
 * @property int<0, max>|null $TracesSampled
 * @property int<0, max>|null $ScorerCount
 * @property int<0, max>|null $ScorerInvocationsRun
 * @property int<0, max>|null $ScorerInvocationsSucceeded
 * @property int<0, max>|null $ScorerInvocationsFailed
 * @property list<Shapes\ModelMonitorScorerStat>|null $PerScorer
 * @property string|null $EvalCriteriaVersion
 */
class GetModelMonitorExecutionResponse extends Response
{
}
