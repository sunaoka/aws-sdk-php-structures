<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListReservationOfferings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $offeringId
 * @property int|null $duration
 * @property double|null $upfrontCharge
 * @property double|null $hourlyCharge
 * @property string|null $currencyCode
 * @property 'ALL_UPFRONT'|'NO_UPFRONT'|null $offeringType
 */
class ReservationOffering extends Shape
{
    /**
     * @param array{
     *     offeringId?: string|null,
     *     duration?: int|null,
     *     upfrontCharge?: double|null,
     *     hourlyCharge?: double|null,
     *     currencyCode?: string|null,
     *     offeringType?: 'ALL_UPFRONT'|'NO_UPFRONT'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
