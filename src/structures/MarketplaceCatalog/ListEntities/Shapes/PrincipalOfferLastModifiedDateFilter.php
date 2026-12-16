<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PrincipalOfferLastModifiedDateFilterDateRange|null $DateRange
 */
class PrincipalOfferLastModifiedDateFilter extends Shape
{
    /**
     * @param array{DateRange?: PrincipalOfferLastModifiedDateFilterDateRange|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
