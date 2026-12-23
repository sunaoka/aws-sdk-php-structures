<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Id
 * @property string|null $DisplayProperties
 */
class AnalyticsWidgetGrouping extends Shape
{
    /**
     * @param array{
     *     Id?: string|null,
     *     DisplayProperties?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
