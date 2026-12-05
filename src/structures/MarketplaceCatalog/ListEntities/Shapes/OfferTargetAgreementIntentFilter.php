<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'Renew'|'Amend'>|null $ValueList
 */
class OfferTargetAgreementIntentFilter extends Shape
{
    /**
     * @param array{ValueList?: list<'Renew'|'Amend'>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
