<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateMetric\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $appId
 * @property string $metricId
 * @property string $name
 * @property string $description
 * @property string $eventType
 * @property string $unitName
 * @property MetricDefinition $definition
 * @property string|null $arn
 * @property 'DRAFT'|'PUBLISHED'|null $stage
 */
class Metric extends Shape
{
    /**
     * @param array{
     *     appId: string,
     *     metricId: string,
     *     name: string,
     *     description: string,
     *     eventType: string,
     *     unitName: string,
     *     definition: MetricDefinition,
     *     arn?: string|null,
     *     stage?: 'DRAFT'|'PUBLISHED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
