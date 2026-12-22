<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateProviderDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DeploymentId
 * @property Shapes\DeploymentTargets|null $DeploymentTargets
 * @property list<string>|null $TargetRegions
 * @property list<Shapes\DeploymentParameter>|null $DeploymentParameters
 * @property 'ENABLED'|'DISABLED'|null $AutoDeploymentMode
 * @property string|null $InvokerRoleArn
 * @property list<string>|null $CrossAccountRoleArns
 * @property string|null $ClientToken
 */
class UpdateProviderDeploymentRequest extends Request
{
    /**
     * @param array{
     *     DeploymentId: string,
     *     DeploymentTargets?: Shapes\DeploymentTargets|null,
     *     TargetRegions?: list<string>|null,
     *     DeploymentParameters?: list<Shapes\DeploymentParameter>|null,
     *     AutoDeploymentMode?: 'ENABLED'|'DISABLED'|null,
     *     InvokerRoleArn?: string|null,
     *     CrossAccountRoleArns?: list<string>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
