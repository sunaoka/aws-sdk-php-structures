<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $AppName
 * @property string $DeploymentId
 * @property string $DeploymentArn
 * @property string $EnvironmentName
 * @property 'QUEUED'|'IN_PROGRESS'|'SUCCEEDED'|'FAILED'|'EXPIRED'|'CANCELLED' $Status
 * @property DeploymentSourceConfig|null $SourceConfig
 * @property string|null $Description
 * @property string|null $DomainName
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 * @property \Aws\Api\DateTimeResult|null $EndedAt
 * @property \Aws\Api\DateTimeResult|null $ExpiredAt
 * @property string|null $StatusReason
 * @property 'INTERNAL_SERVICE_ERROR'|'BUILD_FAILED'|'BUILD_TIMEOUT'|'OUTPUT_DIRECTORY_NOT_FOUND'|'GIT_CLONE_FAILED'|'SOURCE_DOWNLOAD_FAILED'|'CONFIG_RETRIEVAL_FAILED'|'BINDING_RESOLUTION_FAILED'|'RESOURCE_DELETED'|'COLLAPSED'|'AT_ACCOUNT_CONCURRENCY_LIMIT'|'OTHER_DEPLOYMENT_IN_PROGRESS'|'MIGRATION_FAILED'|'BRANCH_LIMIT_EXCEEDED'|'PUBLISHABLE_KEY_LIMIT_EXCEEDED'|'ROLE_NOT_ASSUMABLE'|null $StatusReasonCode
 * @property string|null $BranchName
 * @property string|null $BranchArn
 */
class DeploymentSummary extends Shape
{
    /**
     * @param array{
     *     AppName?: string|null,
     *     DeploymentId: string,
     *     DeploymentArn: string,
     *     EnvironmentName: string,
     *     Status: 'QUEUED'|'IN_PROGRESS'|'SUCCEEDED'|'FAILED'|'EXPIRED'|'CANCELLED',
     *     SourceConfig?: DeploymentSourceConfig|null,
     *     Description?: string|null,
     *     DomainName?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     StartedAt?: \Aws\Api\DateTimeResult|null,
     *     EndedAt?: \Aws\Api\DateTimeResult|null,
     *     ExpiredAt?: \Aws\Api\DateTimeResult|null,
     *     StatusReason?: string|null,
     *     StatusReasonCode?: 'INTERNAL_SERVICE_ERROR'|'BUILD_FAILED'|'BUILD_TIMEOUT'|'OUTPUT_DIRECTORY_NOT_FOUND'|'GIT_CLONE_FAILED'|'SOURCE_DOWNLOAD_FAILED'|'CONFIG_RETRIEVAL_FAILED'|'BINDING_RESOLUTION_FAILED'|'RESOURCE_DELETED'|'COLLAPSED'|'AT_ACCOUNT_CONCURRENCY_LIMIT'|'OTHER_DEPLOYMENT_IN_PROGRESS'|'MIGRATION_FAILED'|'BRANCH_LIMIT_EXCEEDED'|'PUBLISHABLE_KEY_LIMIT_EXCEEDED'|'ROLE_NOT_ASSUMABLE'|null,
     *     BranchName?: string|null,
     *     BranchArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
