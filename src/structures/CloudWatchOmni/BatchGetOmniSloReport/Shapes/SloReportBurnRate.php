<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\BatchGetOmniSloReport\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int $windowMinutes
 * @property double|null $value
 * @property \Aws\Api\DateTimeResult|null $estimatedExhaustionTime
 */
class SloReportBurnRate extends Shape
{
    /**
     * @param array{
     *     windowMinutes: int,
     *     value?: double|null,
     *     estimatedExhaustionTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
