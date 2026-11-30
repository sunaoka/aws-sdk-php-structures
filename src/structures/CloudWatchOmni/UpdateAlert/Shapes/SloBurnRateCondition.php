<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateAlert\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<5, 10080> $windowMinutes
 * @property int<5, 10080>|null $shortWindowMinutes
 * @property double|null $warningThreshold
 * @property double|null $criticalThreshold
 */
class SloBurnRateCondition extends Shape
{
    /**
     * @param array{
     *     windowMinutes: int<5, 10080>,
     *     shortWindowMinutes?: int<5, 10080>|null,
     *     warningThreshold?: double|null,
     *     criticalThreshold?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
