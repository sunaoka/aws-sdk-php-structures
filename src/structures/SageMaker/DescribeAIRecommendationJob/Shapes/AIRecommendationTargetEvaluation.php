<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeAIRecommendationJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ttft-ms'|'throughput'|'cost'|'request-latency-ms'|'requests-per-second'|'cost-per-million-tokens'|'concurrency' $Metric
 * @property 'average'|'p50'|'p90'|'p95'|'p99'|'max'|'min'|null $Stat
 * @property float $Target
 * @property double $Value
 * @property 'MET'|'NOT_MET' $Result
 */
class AIRecommendationTargetEvaluation extends Shape
{
    /**
     * @param array{
     *     Metric: 'ttft-ms'|'throughput'|'cost'|'request-latency-ms'|'requests-per-second'|'cost-per-million-tokens'|'concurrency',
     *     Stat?: 'average'|'p50'|'p90'|'p95'|'p99'|'max'|'min'|null,
     *     Target: float,
     *     Value: double,
     *     Result: 'MET'|'NOT_MET'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
