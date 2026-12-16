<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetProduct\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $locale
 * @property string $productId
 * @property string $catalog
 * @property string $productName
 * @property SellerInformation $manufacturer
 * @property 'DEPLOYED'|'NOT_DEPLOYED'|'NOT_APPLICABLE' $deployedOnAws
 * @property string $shortDescription
 * @property string $longDescription
 * @property string $logoThumbnailUrl
 * @property list<FulfillmentOptionSummary> $fulfillmentOptionSummaries
 * @property list<Category> $categories
 * @property list<string> $highlights
 * @property list<PromotionalMedia> $promotionalMedia
 * @property list<ResourceShape> $resources
 * @property list<SellerEngagement> $sellerEngagements
 * @property string $listingId
 * @property list<PurchaseIndicator> $purchaseIndicators
 */
class GetProductResult extends Shape
{
    /**
     * @param array{
     *     locale?: string|null,
     *     productId: string,
     *     catalog: string,
     *     productName: string,
     *     manufacturer: SellerInformation,
     *     deployedOnAws: 'DEPLOYED'|'NOT_DEPLOYED'|'NOT_APPLICABLE',
     *     shortDescription: string,
     *     longDescription: string,
     *     logoThumbnailUrl: string,
     *     fulfillmentOptionSummaries: list<FulfillmentOptionSummary>,
     *     categories: list<Category>,
     *     highlights: list<string>,
     *     promotionalMedia: list<PromotionalMedia>,
     *     resources: list<ResourceShape>,
     *     sellerEngagements: list<SellerEngagement>,
     *     listingId: string,
     *     purchaseIndicators: list<PurchaseIndicator>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
