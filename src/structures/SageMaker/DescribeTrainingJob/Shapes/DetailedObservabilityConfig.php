<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeTrainingJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DcgmMetrics|null $DcgmMetrics
 * @property HostMetrics|null $HostMetrics
 * @property NcclMetrics|null $NcclMetrics
 * @property NetworkMetrics|null $NetworkMetrics
 */
class DetailedObservabilityConfig extends Shape
{
    /**
     * @param array{
     *     DcgmMetrics?: DcgmMetrics|null,
     *     HostMetrics?: HostMetrics|null,
     *     NcclMetrics?: NcclMetrics|null,
     *     NetworkMetrics?: NetworkMetrics|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
