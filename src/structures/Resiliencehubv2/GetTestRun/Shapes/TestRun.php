<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetTestRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $testRunId
 * @property string $testId
 * @property 'INITIALIZING'|'RUNNING'|'STOPPING'|'PASSED'|'FAILED'|'STOPPED'|'ERROR'|'FAILED_TO_COMPLETE' $status
 * @property string|null $serviceArn
 * @property \Aws\Api\DateTimeResult $startedAt
 * @property \Aws\Api\DateTimeResult|null $endedAt
 * @property list<ExperimentDetails>|null $experiments
 * @property int|null $eventCount
 * @property array<string, list<string>>|null $parameters
 * @property int|null $maxDurationInMinutes
 * @property string|null $errorMessage
 * @property 'SUCCESS_CRITERIA_NOT_MET'|'PERMISSION_DENIED'|'INVALID_CONFIGURATION'|'STOP_CONDITION_NOT_OK'|'TARGET_NOT_FOUND'|'QUOTA_EXCEEDED'|'POLICY_NOT_CONFIGURED'|'POLICY_RTO_MISMATCH'|'TIMEOUT'|'INTERNAL_ERROR'|null $reasonCode
 * @property list<StopCondition>|null $stopConditions
 * @property LoggingConfiguration|null $loggingConfiguration
 * @property string|null $roleName
 * @property string $testTemplateArn
 * @property string|null $testTemplateVersion
 * @property TestRunReportConfiguration|null $reportConfiguration
 * @property TestRunPolicySnapshot|null $policy
 * @property TestRunEffectivePolicyValues|null $effectivePolicyValues
 * @property ReportGenerationResult|null $reportOutput
 * @property string|null $regionSwitchPlanArn
 * @property string|null $regionSwitchExecutionId
 * @property PermissionModel|null $permissionModel
 * @property list<string>|null $regions
 * @property 'SINGLE_ACCOUNT'|'MULTI_ACCOUNT'|null $accountTargeting
 * @property DevOpsAgentInvestigation|null $devOpsAgentInvestigation
 */
class TestRun extends Shape
{
    /**
     * @param array{
     *     testRunId: string,
     *     testId: string,
     *     status: 'INITIALIZING'|'RUNNING'|'STOPPING'|'PASSED'|'FAILED'|'STOPPED'|'ERROR'|'FAILED_TO_COMPLETE',
     *     serviceArn?: string|null,
     *     startedAt: \Aws\Api\DateTimeResult,
     *     endedAt?: \Aws\Api\DateTimeResult|null,
     *     experiments?: list<ExperimentDetails>|null,
     *     eventCount?: int|null,
     *     parameters?: array<string, list<string>>|null,
     *     maxDurationInMinutes?: int|null,
     *     errorMessage?: string|null,
     *     reasonCode?: 'SUCCESS_CRITERIA_NOT_MET'|'PERMISSION_DENIED'|'INVALID_CONFIGURATION'|'STOP_CONDITION_NOT_OK'|'TARGET_NOT_FOUND'|'QUOTA_EXCEEDED'|'POLICY_NOT_CONFIGURED'|'POLICY_RTO_MISMATCH'|'TIMEOUT'|'INTERNAL_ERROR'|null,
     *     stopConditions?: list<StopCondition>|null,
     *     loggingConfiguration?: LoggingConfiguration|null,
     *     roleName?: string|null,
     *     testTemplateArn: string,
     *     testTemplateVersion?: string|null,
     *     reportConfiguration?: TestRunReportConfiguration|null,
     *     policy?: TestRunPolicySnapshot|null,
     *     effectivePolicyValues?: TestRunEffectivePolicyValues|null,
     *     reportOutput?: ReportGenerationResult|null,
     *     regionSwitchPlanArn?: string|null,
     *     regionSwitchExecutionId?: string|null,
     *     permissionModel?: PermissionModel|null,
     *     regions?: list<string>|null,
     *     accountTargeting?: 'SINGLE_ACCOUNT'|'MULTI_ACCOUNT'|null,
     *     devOpsAgentInvestigation?: DevOpsAgentInvestigation|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
