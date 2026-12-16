<?php

namespace Sunaoka\Aws\Structures\MarketplaceAgreement\ListAgreementRequests\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<ResourceShape>|null $resources
 * @property string|null $offerId
 * @property string|null $offerSetId
 * @property string|null $principalOfferId
 */
class ProposalSummary extends Shape
{
    /**
     * @param array{
     *     resources?: list<ResourceShape>|null,
     *     offerId?: string|null,
     *     offerSetId?: string|null,
     *     principalOfferId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
