<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ResourceType
 * @property list<AnalyticsTagFilterValue>|null $Values
 */
class AnalyticsTagFilterCondition extends Shape
{
    /**
     * @param array{
     *     ResourceType: string,
     *     Values?: list<AnalyticsTagFilterValue>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
