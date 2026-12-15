<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListTestRuns\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $testRunId
 * @property 'INITIALIZING'|'RUNNING'|'STOPPING'|'PASSED'|'FAILED'|'STOPPED'|'ERROR'|'FAILED_TO_COMPLETE' $status
 * @property \Aws\Api\DateTimeResult $startedAt
 * @property \Aws\Api\DateTimeResult|null $endedAt
 * @property string $testTemplateArn
 * @property string|null $testTemplateVersion
 * @property string|null $serviceArn
 * @property string|null $errorMessage
 * @property 'SUCCESS_CRITERIA_NOT_MET'|'PERMISSION_DENIED'|'INVALID_CONFIGURATION'|'STOP_CONDITION_NOT_OK'|'TARGET_NOT_FOUND'|'QUOTA_EXCEEDED'|'POLICY_NOT_CONFIGURED'|'POLICY_RTO_MISMATCH'|'TIMEOUT'|'INTERNAL_ERROR'|null $reasonCode
 * @property 'SINGLE_ACCOUNT'|'MULTI_ACCOUNT'|null $accountTargeting
 */
class TestRunSummary extends Shape
{
    /**
     * @param array{
     *     testRunId: string,
     *     status: 'INITIALIZING'|'RUNNING'|'STOPPING'|'PASSED'|'FAILED'|'STOPPED'|'ERROR'|'FAILED_TO_COMPLETE',
     *     startedAt: \Aws\Api\DateTimeResult,
     *     endedAt?: \Aws\Api\DateTimeResult|null,
     *     testTemplateArn: string,
     *     testTemplateVersion?: string|null,
     *     serviceArn?: string|null,
     *     errorMessage?: string|null,
     *     reasonCode?: 'SUCCESS_CRITERIA_NOT_MET'|'PERMISSION_DENIED'|'INVALID_CONFIGURATION'|'STOP_CONDITION_NOT_OK'|'TARGET_NOT_FOUND'|'QUOTA_EXCEEDED'|'POLICY_NOT_CONFIGURED'|'POLICY_RTO_MISMATCH'|'TIMEOUT'|'INTERNAL_ERROR'|null,
     *     accountTargeting?: 'SINGLE_ACCOUNT'|'MULTI_ACCOUNT'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
