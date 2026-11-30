<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $experimentId
 * @property string $runId
 * @property 'REPORTED'|'HOSTED' $source
 * @property 'RUNNING'|'STOPPING'|'COMPLETED'|'DID_NOT_FINISH' $status
 * @property 'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'RESULTS_WRITE_FAILED'|null $statusReason
 * @property string|null $statusDetail
 * @property ExperimentProducer|null $producer
 * @property string $producerPrincipal
 * @property TargetConfig $target
 * @property ControlSource|null $control
 * @property string|null $controlRunId
 * @property 'TARGET'|'CONTROL' $role
 * @property string|null $targetRunId
 * @property ExperimentRunDataset|null $dataset
 * @property list<ExperimentEvaluator>|null $evaluators
 * @property ExperimentRule|null $rule
 * @property array<string, string>|null $metadata
 * @property string|null $description
 * @property RunTraceStats|null $traceStats
 * @property BatchEvaluationProgress|null $batchEvaluation
 * @property ExperimentCaseSummary|null $summary
 * @property list<EvaluatorMetric>|null $metrics
 * @property int|null $caseRecordsWritten
 * @property 'PASSED'|'FAILED'|'DID_NOT_FINISH'|null $verdict
 * @property 'PASSED'|'NOT_SCORED_RATE_ABOVE_MAX'|'PASS_RATE_BELOW_MIN'|'AVERAGE_BELOW_MIN'|'AVERAGE_ABOVE_MAX'|'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'BELOW_CONTROL'|'REGRESSED_CASES_ABOVE_MAX'|'FIXED_CASES_BELOW_MIN'|'UNPAIRED_CASE_RATE_ABOVE_MAX'|'SCORE_REGRESSED'|'CONTROL_DID_NOT_FINISH'|'RESULTS_WRITE_FAILED'|null $verdictReasonCode
 * @property string|null $verdictReason
 * @property list<VerdictCheck>|null $checks
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult|null $startedAt
 * @property \Aws\Api\DateTimeResult|null $completedAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class ExperimentRunDetails extends Shape
{
    /**
     * @param array{
     *     experimentId: string,
     *     runId: string,
     *     source: 'REPORTED'|'HOSTED',
     *     status: 'RUNNING'|'STOPPING'|'COMPLETED'|'DID_NOT_FINISH',
     *     statusReason?: 'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'RESULTS_WRITE_FAILED'|null,
     *     statusDetail?: string|null,
     *     producer?: ExperimentProducer|null,
     *     producerPrincipal: string,
     *     target: TargetConfig,
     *     control?: ControlSource|null,
     *     controlRunId?: string|null,
     *     role: 'TARGET'|'CONTROL',
     *     targetRunId?: string|null,
     *     dataset?: ExperimentRunDataset|null,
     *     evaluators?: list<ExperimentEvaluator>|null,
     *     rule?: ExperimentRule|null,
     *     metadata?: array<string, string>|null,
     *     description?: string|null,
     *     traceStats?: RunTraceStats|null,
     *     batchEvaluation?: BatchEvaluationProgress|null,
     *     summary?: ExperimentCaseSummary|null,
     *     metrics?: list<EvaluatorMetric>|null,
     *     caseRecordsWritten?: int|null,
     *     verdict?: 'PASSED'|'FAILED'|'DID_NOT_FINISH'|null,
     *     verdictReasonCode?: 'PASSED'|'NOT_SCORED_RATE_ABOVE_MAX'|'PASS_RATE_BELOW_MIN'|'AVERAGE_BELOW_MIN'|'AVERAGE_ABOVE_MAX'|'STOPPED'|'RUNNER_FAILED'|'RESULTS_WRITE_DENIED'|'INTERNAL_ERROR'|'BELOW_CONTROL'|'REGRESSED_CASES_ABOVE_MAX'|'FIXED_CASES_BELOW_MIN'|'UNPAIRED_CASE_RATE_ABOVE_MAX'|'SCORE_REGRESSED'|'CONTROL_DID_NOT_FINISH'|'RESULTS_WRITE_FAILED'|null,
     *     verdictReason?: string|null,
     *     checks?: list<VerdictCheck>|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     startedAt?: \Aws\Api\DateTimeResult|null,
     *     completedAt?: \Aws\Api\DateTimeResult|null,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
