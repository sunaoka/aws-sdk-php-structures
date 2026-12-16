<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOffer;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $locale
 * @property string $principalOfferId
 * @property string $catalog
 * @property string|null $principalOfferName
 * @property \Aws\Api\DateTimeResult|null $availableFromTime
 * @property \Aws\Api\DateTimeResult|null $expirationTime
 * @property Shapes\SellerInformation $sellerOfRecord
 * @property string $agreementProposalId
 * @property list<Shapes\PurchaseOptionBadge> $badges
 */
class GetPrincipalOfferResponse extends Response
{
}
