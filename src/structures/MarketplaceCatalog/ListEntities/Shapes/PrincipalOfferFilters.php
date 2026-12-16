<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PrincipalOfferEntityIdFilter|null $EntityId
 * @property PrincipalOfferNameFilter|null $Name
 * @property PrincipalOfferReleaseDateFilter|null $ReleaseDate
 * @property PrincipalOfferAvailabilityEndDateFilter|null $AvailabilityEndDate
 * @property PrincipalOfferBuyerAccountsFilter|null $BuyerAccounts
 * @property PrincipalOfferStateFilter|null $State
 * @property PrincipalOfferLastModifiedDateFilter|null $LastModifiedDate
 * @property PrincipalOfferTargetAgreementIdFilter|null $TargetAgreementId
 * @property PrincipalOfferTargetAgreementIntentFilter|null $TargetAgreementIntent
 * @property PrincipalOfferAcceptanceStrategyFilter|null $AcceptanceStrategy
 */
class PrincipalOfferFilters extends Shape
{
    /**
     * @param array{
     *     EntityId?: PrincipalOfferEntityIdFilter|null,
     *     Name?: PrincipalOfferNameFilter|null,
     *     ReleaseDate?: PrincipalOfferReleaseDateFilter|null,
     *     AvailabilityEndDate?: PrincipalOfferAvailabilityEndDateFilter|null,
     *     BuyerAccounts?: PrincipalOfferBuyerAccountsFilter|null,
     *     State?: PrincipalOfferStateFilter|null,
     *     LastModifiedDate?: PrincipalOfferLastModifiedDateFilter|null,
     *     TargetAgreementId?: PrincipalOfferTargetAgreementIdFilter|null,
     *     TargetAgreementIntent?: PrincipalOfferTargetAgreementIntentFilter|null,
     *     AcceptanceStrategy?: PrincipalOfferAcceptanceStrategyFilter|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
