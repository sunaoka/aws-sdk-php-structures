<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetOffer\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $locale
 * @property string $offerId
 * @property string $catalog
 * @property string|null $offerName
 * @property \Aws\Api\DateTimeResult|null $expirationTime
 * @property \Aws\Api\DateTimeResult|null $availableFromTime
 * @property SellerInformation $sellerOfRecord
 * @property list<OfferAssociatedEntity> $associatedEntities
 * @property string $agreementProposalId
 * @property string|null $replacementAgreementId
 * @property string|null $amendmentAgreementId
 * @property PricingModel $pricingModel
 * @property list<PurchaseOptionBadge> $badges
 * @property array<string, list<SellerComplianceDocument>>|null $sellerComplianceDocuments
 */
class GetOfferResult extends Shape
{
    /**
     * @param array{
     *     locale?: string|null,
     *     offerId: string,
     *     catalog: string,
     *     offerName?: string|null,
     *     expirationTime?: \Aws\Api\DateTimeResult|null,
     *     availableFromTime?: \Aws\Api\DateTimeResult|null,
     *     sellerOfRecord: SellerInformation,
     *     associatedEntities: list<OfferAssociatedEntity>,
     *     agreementProposalId: string,
     *     replacementAgreementId?: string|null,
     *     amendmentAgreementId?: string|null,
     *     pricingModel: PricingModel,
     *     badges: list<PurchaseOptionBadge>,
     *     sellerComplianceDocuments?: array<string, list<SellerComplianceDocument>>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
