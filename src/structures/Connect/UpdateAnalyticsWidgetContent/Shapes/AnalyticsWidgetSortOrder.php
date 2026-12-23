<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsWidgetContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $MetricAlias
 * @property 'ASC'|'DESC'|null $Direction
 */
class AnalyticsWidgetSortOrder extends Shape
{
    /**
     * @param array{
     *     MetricAlias?: string|null,
     *     Direction?: 'ASC'|'DESC'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
