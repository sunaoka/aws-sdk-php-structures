<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'HOURS'|'DAYS'|'WEEKS'|'MONTHS'|'YEARS' $PeriodType
 * @property int<1, 8766000> $Period
 */
class ValidityPeriod extends Shape
{
    /**
     * @param array{
     *     PeriodType: 'HOURS'|'DAYS'|'WEEKS'|'MONTHS'|'YEARS',
     *     Period: int<1, 8766000>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
