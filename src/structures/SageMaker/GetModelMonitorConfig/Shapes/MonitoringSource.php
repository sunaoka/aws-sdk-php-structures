<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SageMakerEndpointSource|null $SageMakerEndpoint
 * @property BedrockModelSource|null $BedrockModel
 */
class MonitoringSource extends Shape
{
    /**
     * @param array{
     *     SageMakerEndpoint?: SageMakerEndpointSource|null,
     *     BedrockModel?: BedrockModelSource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
