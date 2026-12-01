<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property Shapes\DeploymentSourceConfigRequest|null $SourceConfig
 * @property string|null $Description
 * @property array<string, string>|null $Tags
 * @property string|null $BranchArn
 * @property 'REUSE'|'CREATE_NEW'|null $PublishableKeyAction
 */
class CreateDeploymentRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     SourceConfig?: Shapes\DeploymentSourceConfigRequest|null,
     *     Description?: string|null,
     *     Tags?: array<string, string>|null,
     *     BranchArn?: string|null,
     *     PublishableKeyAction?: 'REUSE'|'CREATE_NEW'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
