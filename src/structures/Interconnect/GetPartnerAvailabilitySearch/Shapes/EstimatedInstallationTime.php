<?php

namespace Sunaoka\Aws\Structures\Interconnect\GetPartnerAvailabilitySearch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max> $min
 * @property int<1, max> $max
 * @property 'CALENDAR_DAYS'|'BUSINESS_DAYS'|'WEEKS' $unit
 */
class EstimatedInstallationTime extends Shape
{
    /**
     * @param array{
     *     min: int<1, max>,
     *     max: int<1, max>,
     *     unit: 'CALENDAR_DAYS'|'BUSINESS_DAYS'|'WEEKS'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
