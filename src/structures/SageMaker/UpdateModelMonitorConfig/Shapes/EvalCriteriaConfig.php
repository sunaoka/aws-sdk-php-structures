<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateModelMonitorConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EvalCriteriaArn
 * @property string|null $EvalCriteriaVersion
 * @property ModelMonitorSampling $Sampling
 */
class EvalCriteriaConfig extends Shape
{
    /**
     * @param array{
     *     EvalCriteriaArn: string,
     *     EvalCriteriaVersion?: string|null,
     *     Sampling: ModelMonitorSampling
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
