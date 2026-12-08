<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeTrainingPlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'training-job'|'hyperpod-cluster'|'endpoint'|'studio-apps' $TargetResource
 * @property 'Pending'|'Active'|'Failed'|'Deleting' $Status
 */
class ResourceAssociation extends Shape
{
    /**
     * @param array{
     *     TargetResource: 'training-job'|'hyperpod-cluster'|'endpoint'|'studio-apps',
     *     Status: 'Pending'|'Active'|'Failed'|'Deleting'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
