<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<'Amend'>|null $ValueList
 */
class PrincipalOfferTargetAgreementIntentFilter extends Shape
{
    /**
     * @param array{ValueList?: list<'Amend'>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
