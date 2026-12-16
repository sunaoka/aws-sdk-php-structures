<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOfferTerms;

trait GetPrincipalOfferTermsTrait
{
    /**
     * @param GetPrincipalOfferTermsRequest $args
     * @return GetPrincipalOfferTermsResponse
     */
    public function getPrincipalOfferTerms(GetPrincipalOfferTermsRequest $args)
    {
        $result = parent::getPrincipalOfferTerms($args->toArray());
        return new GetPrincipalOfferTermsResponse($result->toArray());
    }
}
