<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListExperimentRuns\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $runId
 * @property 'REPORTED'|'HOSTED' $source
 * @property 'RUNNING'|'STOPPING'|'COMPLETED'|'DID_NOT_FINISH' $status
 * @property 'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'RESULTS_WRITE_FAILED'|null $statusReason
 * @property 'SDK'|'CUSTOM'|null $producerKind
 * @property string|null $targetVersion
 * @property 'AGENTCORE'|'FILE'|'OTHER'|null $datasetSource
 * @property string|null $datasetId
 * @property string|null $datasetName
 * @property string|null $datasetVersion
 * @property string|null $ruleName
 * @property string|null $ruleContentHash
 * @property array<string, string>|null $metadata
 * @property string|null $description
 * @property RunTraceStats|null $traceStats
 * @property 'PASSED'|'FAILED'|'DID_NOT_FINISH'|null $verdict
 * @property 'PASSED'|'NOT_SCORED_RATE_ABOVE_MAX'|'PASS_RATE_BELOW_MIN'|'AVERAGE_BELOW_MIN'|'AVERAGE_ABOVE_MAX'|'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'BELOW_CONTROL'|'REGRESSED_CASES_ABOVE_MAX'|'FIXED_CASES_BELOW_MIN'|'UNPAIRED_CASE_RATE_ABOVE_MAX'|'SCORE_REGRESSED'|'CONTROL_DID_NOT_FINISH'|'RESULTS_WRITE_FAILED'|null $verdictReasonCode
 * @property string|null $verdictReason
 * @property double|null $passRate
 * @property double|null $controlPassRate
 * @property 'TARGET'|'CONTROL' $role
 * @property string|null $controlRunId
 * @property int|null $casesTotal
 * @property int|null $passed
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult|null $completedAt
 */
class ExperimentRunSummary extends Shape
{
    /**
     * @param array{
     *     runId: string,
     *     source: 'REPORTED'|'HOSTED',
     *     status: 'RUNNING'|'STOPPING'|'COMPLETED'|'DID_NOT_FINISH',
     *     statusReason?: 'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'RESULTS_WRITE_FAILED'|null,
     *     producerKind?: 'SDK'|'CUSTOM'|null,
     *     targetVersion?: string|null,
     *     datasetSource?: 'AGENTCORE'|'FILE'|'OTHER'|null,
     *     datasetId?: string|null,
     *     datasetName?: string|null,
     *     datasetVersion?: string|null,
     *     ruleName?: string|null,
     *     ruleContentHash?: string|null,
     *     metadata?: array<string, string>|null,
     *     description?: string|null,
     *     traceStats?: RunTraceStats|null,
     *     verdict?: 'PASSED'|'FAILED'|'DID_NOT_FINISH'|null,
     *     verdictReasonCode?: 'PASSED'|'NOT_SCORED_RATE_ABOVE_MAX'|'PASS_RATE_BELOW_MIN'|'AVERAGE_BELOW_MIN'|'AVERAGE_ABOVE_MAX'|'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'BELOW_CONTROL'|'REGRESSED_CASES_ABOVE_MAX'|'FIXED_CASES_BELOW_MIN'|'UNPAIRED_CASE_RATE_ABOVE_MAX'|'SCORE_REGRESSED'|'CONTROL_DID_NOT_FINISH'|'RESULTS_WRITE_FAILED'|null,
     *     verdictReason?: string|null,
     *     passRate?: double|null,
     *     controlPassRate?: double|null,
     *     role: 'TARGET'|'CONTROL',
     *     controlRunId?: string|null,
     *     casesTotal?: int|null,
     *     passed?: int|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     completedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
