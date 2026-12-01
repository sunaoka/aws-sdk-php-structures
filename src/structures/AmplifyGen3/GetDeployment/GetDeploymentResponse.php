<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDeployment;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AppName
 * @property string $DeploymentId
 * @property string $DeploymentArn
 * @property string $EnvironmentName
 * @property Shapes\DeploymentSourceConfig|null $SourceConfig
 * @property string|null $Description
 * @property 'QUEUED'|'IN_PROGRESS'|'SUCCEEDED'|'FAILED'|'EXPIRED'|'CANCELLED' $Status
 * @property string|null $DomainName
 * @property list<Shapes\AliasSummary>|null $Aliases
 * @property list<Shapes\EnvironmentVariableOutput>|null $EnvironmentVariables
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 * @property \Aws\Api\DateTimeResult|null $EndedAt
 * @property \Aws\Api\DateTimeResult|null $ExpiredAt
 * @property string|null $StatusReason
 * @property 'INTERNAL_SERVICE_ERROR'|'BUILD_FAILED'|'BUILD_TIMEOUT'|'OUTPUT_DIRECTORY_NOT_FOUND'|'GIT_CLONE_FAILED'|'SOURCE_DOWNLOAD_FAILED'|'CONFIG_RETRIEVAL_FAILED'|'BINDING_RESOLUTION_FAILED'|'RESOURCE_DELETED'|'COLLAPSED'|'AT_ACCOUNT_CONCURRENCY_LIMIT'|'OTHER_DEPLOYMENT_IN_PROGRESS'|'MIGRATION_FAILED'|'BRANCH_LIMIT_EXCEEDED'|'PUBLISHABLE_KEY_LIMIT_EXCEEDED'|'ROLE_NOT_ASSUMABLE'|null $StatusReasonCode
 * @property string|null $SessionPolicy
 * @property Shapes\DeploymentBranch|null $Branch
 * @property Shapes\DeploymentBackend|null $Backend
 * @property Shapes\DeploymentSteps|null $Steps
 */
class GetDeploymentResponse extends Response
{
}
