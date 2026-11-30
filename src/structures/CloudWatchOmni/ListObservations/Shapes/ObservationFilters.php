<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListObservations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'ACTIVE'|'INACTIVE'>|null $status
 * @property list<'LOW'|'MEDIUM'|'HIGH'>|null $severity
 * @property list<string>|null $services
 * @property IntelligenceTimeRange|null $timeRange
 */
class ObservationFilters extends Shape
{
    /**
     * @param array{
     *     status?: list<'ACTIVE'|'INACTIVE'>|null,
     *     severity?: list<'LOW'|'MEDIUM'|'HIGH'>|null,
     *     services?: list<string>|null,
     *     timeRange?: IntelligenceTimeRange|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
