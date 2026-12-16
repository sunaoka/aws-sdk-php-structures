<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PrincipalOfferAvailabilityEndDateFilterDateRange|null $DateRange
 */
class PrincipalOfferAvailabilityEndDateFilter extends Shape
{
    /**
     * @param array{DateRange?: PrincipalOfferAvailabilityEndDateFilterDateRange|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
