<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Start
 * @property string|null $End
 * @property string|null $Timezone
 */
class AnalyticsTimeRangeSegment extends Shape
{
    /**
     * @param array{
     *     Start: string,
     *     End?: string|null,
     *     Timezone?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
