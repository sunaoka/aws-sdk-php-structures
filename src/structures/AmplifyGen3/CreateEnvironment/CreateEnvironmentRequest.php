<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $EnvironmentRoleArn
 * @property 'SCOPED'|'FULL'|null $EnvironmentRolePermissionMode
 * @property Shapes\EnvironmentSourceConfigRequest|null $SourceConfig
 * @property Shapes\GradualRolloutConfig|null $GradualRolloutConfig
 * @property array<string, string>|null $Tags
 * @property Shapes\EnvironmentWebConfigRequest|null $Web
 * @property Shapes\EnvironmentNetworkConfigRequest|null $NetworkConfig
 * @property Shapes\EnvironmentBackendConfigRequest|null $Backend
 */
class CreateEnvironmentRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     EnvironmentRoleArn: string,
     *     EnvironmentRolePermissionMode?: 'SCOPED'|'FULL'|null,
     *     SourceConfig?: Shapes\EnvironmentSourceConfigRequest|null,
     *     GradualRolloutConfig?: Shapes\GradualRolloutConfig|null,
     *     Tags?: array<string, string>|null,
     *     Web?: Shapes\EnvironmentWebConfigRequest|null,
     *     NetworkConfig?: Shapes\EnvironmentNetworkConfigRequest|null,
     *     Backend?: Shapes\EnvironmentBackendConfigRequest|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
