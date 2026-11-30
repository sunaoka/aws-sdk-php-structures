<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $serviceName
 * @property string|null $serviceNamespace
 * @property string|null $cloudProvider
 * @property string|null $cloudAccountId
 * @property string|null $cloudRegion
 * @property string|null $deploymentEnvironmentName
 */
class SloServiceAttributes extends Shape
{
    /**
     * @param array{
     *     serviceName: string,
     *     serviceNamespace?: string|null,
     *     cloudProvider?: string|null,
     *     cloudAccountId?: string|null,
     *     cloudRegion?: string|null,
     *     deploymentEnvironmentName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
