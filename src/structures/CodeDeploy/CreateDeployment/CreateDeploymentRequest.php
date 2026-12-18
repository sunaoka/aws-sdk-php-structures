<?php

namespace Sunaoka\Aws\Structures\CodeDeploy\CreateDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $applicationName
 * @property string|null $deploymentGroupName
 * @property Shapes\RevisionLocation|null $revision
 * @property string|null $deploymentConfigName
 * @property string|null $description
 * @property bool|null $ignoreApplicationStopFailures
 * @property Shapes\TargetInstances|null $targetInstances
 * @property Shapes\AutoRollbackConfiguration|null $autoRollbackConfiguration
 * @property bool|null $updateOutdatedInstancesOnly
 * @property 'DISALLOW'|'OVERWRITE'|'RETAIN'|null $fileExistsBehavior
 * @property 'STANDARD'|'RESTART'|null $deploymentMode
 * @property Shapes\AlarmConfiguration|null $overrideAlarmConfiguration
 * @property Shapes\EC2DeploymentOptions|null $ec2DeploymentOptions
 * @property 'NORMAL'|'EXPEDITED'|null $priority
 */
class CreateDeploymentRequest extends Request
{
    /**
     * @param array{
     *     applicationName: string,
     *     deploymentGroupName?: string|null,
     *     revision?: Shapes\RevisionLocation|null,
     *     deploymentConfigName?: string|null,
     *     description?: string|null,
     *     ignoreApplicationStopFailures?: bool|null,
     *     targetInstances?: Shapes\TargetInstances|null,
     *     autoRollbackConfiguration?: Shapes\AutoRollbackConfiguration|null,
     *     updateOutdatedInstancesOnly?: bool|null,
     *     fileExistsBehavior?: 'DISALLOW'|'OVERWRITE'|'RETAIN'|null,
     *     deploymentMode?: 'STANDARD'|'RESTART'|null,
     *     overrideAlarmConfiguration?: Shapes\AlarmConfiguration|null,
     *     ec2DeploymentOptions?: Shapes\EC2DeploymentOptions|null,
     *     priority?: 'NORMAL'|'EXPEDITED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
