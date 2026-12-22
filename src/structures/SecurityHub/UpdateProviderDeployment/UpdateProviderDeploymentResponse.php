<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateProviderDeployment;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $DeploymentId
 * @property string $DeploymentArn
 * @property string $TenantId
 * @property string $ProductId
 * @property string $CapabilityId
 * @property string $CapabilityVersion
 * @property Shapes\DeploymentTargets $DeploymentTargets
 * @property list<string> $TargetRegions
 * @property list<Shapes\DeploymentParameter> $DeploymentParameters
 * @property 'ENABLED'|'DISABLED' $AutoDeploymentMode
 * @property string $InvokerRoleArn
 * @property list<string>|null $CrossAccountRoleArns
 * @property 'CAPABILITY_PROVISIONING_IN_PROGRESS'|'CAPABILITY_PROVISIONING_COMPLETED'|'CAPABILITY_PROVISIONING_FAILED'|'PENDING_DEPLOYMENT'|'DEPLOYING'|'DEPLOY_FAILED'|'DEPLOYED'|'DELETING'|'DELETE_FAILED'|'DELETED' $DeploymentStatus
 * @property string|null $DeploymentStatusReason
 * @property string|null $DeploymentResourceArn
 * @property string|null $DeploymentRequestToken
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class UpdateProviderDeploymentResponse extends Response
{
}
