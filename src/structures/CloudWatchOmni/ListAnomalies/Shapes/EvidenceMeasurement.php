<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $quantity
 * @property string|null $statistic
 * @property string|null $unit
 * @property string|null $transform
 * @property double|null $currentValue
 * @property double|null $expectedValue
 * @property double|null $expectedLower
 * @property double|null $expectedUpper
 * @property double|null $threshold
 * @property int<0, max>|null $sampleCount
 * @property int<0, max>|null $periodMinutes
 * @property bool|null $baselineIsNew
 */
class EvidenceMeasurement extends Shape
{
    /**
     * @param array{
     *     quantity?: string|null,
     *     statistic?: string|null,
     *     unit?: string|null,
     *     transform?: string|null,
     *     currentValue?: double|null,
     *     expectedValue?: double|null,
     *     expectedLower?: double|null,
     *     expectedUpper?: double|null,
     *     threshold?: double|null,
     *     sampleCount?: int<0, max>|null,
     *     periodMinutes?: int<0, max>|null,
     *     baselineIsNew?: bool|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
