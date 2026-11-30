<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\BatchGetOmniSloReport\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<10, 10080>|null $windowMinutes
 */
class SloReportBurnRateInput extends Shape
{
    /**
     * @param array{windowMinutes?: int<10, 10080>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
