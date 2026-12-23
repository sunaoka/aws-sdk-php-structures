<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsWidgetContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Name
 */
class AnalyticsWidgetMetricOverrides extends Shape
{
    /**
     * @param array{Name?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
