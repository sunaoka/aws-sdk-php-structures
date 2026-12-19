<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ClusterArn
 * @property string $Namespace
 * @property string|null $QueueName
 * @property string|null $PriorityClassName
 * @property AIRecommendationComputeAllowance $ComputeAllowance
 */
class AIRecommendationClusterConfig extends Shape
{
    /**
     * @param array{
     *     ClusterArn: string,
     *     Namespace: string,
     *     QueueName?: string|null,
     *     PriorityClassName?: string|null,
     *     ComputeAllowance: AIRecommendationComputeAllowance
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
