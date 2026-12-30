<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateMetricContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $MetricName
 * @property string $Alias
 * @property string $Stat
 */
class EventAggregate extends Shape
{
    /**
     * @param array{
     *     MetricName: string,
     *     Alias: string,
     *     Stat: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
