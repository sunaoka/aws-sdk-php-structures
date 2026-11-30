<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateMetric;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $appId
 * @property string $metricId
 * @property string|null $name
 * @property string|null $description
 * @property string|null $eventType
 * @property string|null $unitName
 * @property Shapes\MetricDefinition|null $definition
 */
class UpdateMetricRequest extends Request
{
    /**
     * @param array{
     *     appId: string,
     *     metricId: string,
     *     name?: string|null,
     *     description?: string|null,
     *     eventType?: string|null,
     *     unitName?: string|null,
     *     definition?: Shapes\MetricDefinition|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
