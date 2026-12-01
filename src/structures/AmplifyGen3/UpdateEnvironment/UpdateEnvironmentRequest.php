<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string|null $EnvironmentRoleArn
 * @property 'SCOPED'|'FULL'|null $EnvironmentRolePermissionMode
 * @property Shapes\EnvironmentUpdateSourceConfigRequest|null $SourceConfig
 * @property list<Shapes\WafLogConfigRequest>|null $WafLogConfigs
 * @property Shapes\GradualRolloutConfig|null $GradualRolloutConfig
 * @property Shapes\EnvironmentUpdateWebConfigRequest|null $Web
 * @property Shapes\EnvironmentUpdateBackendRequest|null $Backend
 * @property Shapes\EnvironmentUpdateNetworkConfigRequest|null $NetworkConfig
 */
class UpdateEnvironmentRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     EnvironmentRoleArn?: string|null,
     *     EnvironmentRolePermissionMode?: 'SCOPED'|'FULL'|null,
     *     SourceConfig?: Shapes\EnvironmentUpdateSourceConfigRequest|null,
     *     WafLogConfigs?: list<Shapes\WafLogConfigRequest>|null,
     *     GradualRolloutConfig?: Shapes\GradualRolloutConfig|null,
     *     Web?: Shapes\EnvironmentUpdateWebConfigRequest|null,
     *     Backend?: Shapes\EnvironmentUpdateBackendRequest|null,
     *     NetworkConfig?: Shapes\EnvironmentUpdateNetworkConfigRequest|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
