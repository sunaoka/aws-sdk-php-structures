<?php

namespace Sunaoka\Aws\Structures\SecurityHub\CreateProviderDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $TenantId
 * @property string $CapabilityId
 * @property Shapes\DeploymentTargets $DeploymentTargets
 * @property list<string> $TargetRegions
 * @property list<Shapes\DeploymentParameter>|null $DeploymentParameters
 * @property 'ENABLED'|'DISABLED'|null $AutoDeploymentMode
 * @property string $InvokerRoleArn
 * @property list<string>|null $CrossAccountRoleArns
 * @property string|null $ClientToken
 * @property array<string, string>|null $Tags
 */
class CreateProviderDeploymentRequest extends Request
{
    /**
     * @param array{
     *     TenantId: string,
     *     CapabilityId: string,
     *     DeploymentTargets: Shapes\DeploymentTargets,
     *     TargetRegions: list<string>,
     *     DeploymentParameters?: list<Shapes\DeploymentParameter>|null,
     *     AutoDeploymentMode?: 'ENABLED'|'DISABLED'|null,
     *     InvokerRoleArn: string,
     *     CrossAccountRoleArns?: list<string>|null,
     *     ClientToken?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
