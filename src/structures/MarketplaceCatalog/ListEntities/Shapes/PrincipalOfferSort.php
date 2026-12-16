<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EntityId'|'Name'|'ReleaseDate'|'AvailabilityEndDate'|'BuyerAccounts'|'State'|'LastModifiedDate'|'TargetAgreementId'|'TargetAgreementIntent'|'AcceptanceStrategy'|null $SortBy
 * @property 'ASCENDING'|'DESCENDING'|null $SortOrder
 */
class PrincipalOfferSort extends Shape
{
    /**
     * @param array{
     *     SortBy?: 'EntityId'|'Name'|'ReleaseDate'|'AvailabilityEndDate'|'BuyerAccounts'|'State'|'LastModifiedDate'|'TargetAgreementId'|'TargetAgreementIntent'|'AcceptanceStrategy'|null,
     *     SortOrder?: 'ASCENDING'|'DESCENDING'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
