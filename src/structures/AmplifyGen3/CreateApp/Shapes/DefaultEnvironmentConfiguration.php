<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PRODUCTION'|'PREVIEW' $EnvironmentType
 * @property EnvironmentPermissionsConfigRequest $EnvironmentPermissionsConfig
 * @property EnvironmentNetworkConfigRequest|null $EnvironmentNetworkConfig
 * @property EnvironmentBackendConfigRequest|null $Backend
 */
class DefaultEnvironmentConfiguration extends Shape
{
    /**
     * @param array{
     *     EnvironmentType: 'PRODUCTION'|'PREVIEW',
     *     EnvironmentPermissionsConfig: EnvironmentPermissionsConfigRequest,
     *     EnvironmentNetworkConfig?: EnvironmentNetworkConfigRequest|null,
     *     Backend?: EnvironmentBackendConfigRequest|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
