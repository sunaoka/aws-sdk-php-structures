<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListModelMonitorConfigs\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'SageMakerEndpoint'|'BedrockModel' $TargetType
 * @property string $TargetName
 */
class ModelMonitorTarget extends Shape
{
    /**
     * @param array{
     *     TargetType: 'SageMakerEndpoint'|'BedrockModel',
     *     TargetName: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
