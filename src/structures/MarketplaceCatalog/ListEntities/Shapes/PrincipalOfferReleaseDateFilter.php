<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PrincipalOfferReleaseDateFilterDateRange|null $DateRange
 */
class PrincipalOfferReleaseDateFilter extends Shape
{
    /**
     * @param array{DateRange?: PrincipalOfferReleaseDateFilterDateRange|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
