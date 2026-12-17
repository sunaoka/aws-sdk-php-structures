<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ttft-ms'|'throughput'|'cost'|'request-latency-ms'|'requests-per-second'|'cost-per-million-tokens' $Metric
 * @property 'average'|'p50'|'p90'|'p95'|'p99'|'max'|'min'|null $Stat
 * @property float|null $Target
 */
class AIRecommendationConstraint extends Shape
{
    /**
     * @param array{
     *     Metric: 'ttft-ms'|'throughput'|'cost'|'request-latency-ms'|'requests-per-second'|'cost-per-million-tokens',
     *     Stat?: 'average'|'p50'|'p90'|'p95'|'p99'|'max'|'min'|null,
     *     Target?: float|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
