<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'OK'|'WARNING'|'CRITICAL'|'NODATA' $value
 * @property string|null $noDataReason
 * @property \Aws\Api\DateTimeResult|null $transitionedAt
 * @property SloStateTransitionMeasurement|null $stateTransitionMeasurement
 */
class SloStateInfo extends Shape
{
    /**
     * @param array{
     *     value: 'OK'|'WARNING'|'CRITICAL'|'NODATA',
     *     noDataReason?: string|null,
     *     transitionedAt?: \Aws\Api\DateTimeResult|null,
     *     stateTransitionMeasurement?: SloStateTransitionMeasurement|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
