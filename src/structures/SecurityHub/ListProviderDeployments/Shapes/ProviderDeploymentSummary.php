<?php

namespace Sunaoka\Aws\Structures\SecurityHub\ListProviderDeployments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DeploymentId
 * @property string $DeploymentArn
 * @property string $TenantId
 * @property string $ProductId
 * @property string $CapabilityId
 * @property string $CapabilityVersion
 * @property 'CAPABILITY_PROVISIONING_IN_PROGRESS'|'CAPABILITY_PROVISIONING_COMPLETED'|'CAPABILITY_PROVISIONING_FAILED'|'PENDING_DEPLOYMENT'|'DEPLOYING'|'DEPLOY_FAILED'|'DEPLOYED'|'DELETING'|'DELETE_FAILED'|'DELETED' $DeploymentStatus
 * @property 'ENABLED'|'DISABLED' $AutoDeploymentMode
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 */
class ProviderDeploymentSummary extends Shape
{
    /**
     * @param array{
     *     DeploymentId: string,
     *     DeploymentArn: string,
     *     TenantId: string,
     *     ProductId: string,
     *     CapabilityId: string,
     *     CapabilityVersion: string,
     *     DeploymentStatus: 'CAPABILITY_PROVISIONING_IN_PROGRESS'|'CAPABILITY_PROVISIONING_COMPLETED'|'CAPABILITY_PROVISIONING_FAILED'|'PENDING_DEPLOYMENT'|'DEPLOYING'|'DEPLOY_FAILED'|'DEPLOYED'|'DELETING'|'DELETE_FAILED'|'DELETED',
     *     AutoDeploymentMode: 'ENABLED'|'DISABLED',
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     StartedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
