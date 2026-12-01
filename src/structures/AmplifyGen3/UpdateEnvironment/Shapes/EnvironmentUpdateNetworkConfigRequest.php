<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $BuildNetworkConnectorArn
 * @property string|null $ComputeNetworkConnectorArn
 */
class EnvironmentUpdateNetworkConfigRequest extends Shape
{
    /**
     * @param array{
     *     BuildNetworkConnectorArn?: string|null,
     *     ComputeNetworkConnectorArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
