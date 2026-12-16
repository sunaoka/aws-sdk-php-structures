<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery;

class MarketplaceDiscoveryClient extends \Aws\MarketplaceDiscovery\MarketplaceDiscoveryClient
{
    use BatchGetOffer\BatchGetOfferTrait;
    use BatchGetProduct\BatchGetProductTrait;
    use GetListing\GetListingTrait;
    use GetOffer\GetOfferTrait;
    use GetOfferSet\GetOfferSetTrait;
    use GetOfferTerms\GetOfferTermsTrait;
    use GetPrincipalOffer\GetPrincipalOfferTrait;
    use GetPrincipalOfferTerms\GetPrincipalOfferTermsTrait;
    use GetProduct\GetProductTrait;
    use ListFulfillmentOptions\ListFulfillmentOptionsTrait;
    use ListListingAttributes\ListListingAttributesTrait;
    use ListPurchaseOptions\ListPurchaseOptionsTrait;
    use SearchFacets\SearchFacetsTrait;
    use SearchListings\SearchListingsTrait;
}
