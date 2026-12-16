<?php

namespace Sunaoka\Aws\Structures\MarketplaceCatalog\ListEntities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Name
 * @property string|null $ReleaseDate
 * @property string|null $AvailabilityEndDate
 * @property list<string>|null $BuyerAccounts
 * @property 'Draft'|'Released'|null $State
 * @property string|null $TargetAgreementId
 * @property 'Amend'|null $TargetAgreementIntent
 * @property 'AutoAcceptance'|null $AcceptanceStrategy
 */
class PrincipalOfferSummary extends Shape
{
    /**
     * @param array{
     *     Name?: string|null,
     *     ReleaseDate?: string|null,
     *     AvailabilityEndDate?: string|null,
     *     BuyerAccounts?: list<string>|null,
     *     State?: 'Draft'|'Released'|null,
     *     TargetAgreementId?: string|null,
     *     TargetAgreementIntent?: 'Amend'|null,
     *     AcceptanceStrategy?: 'AutoAcceptance'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
