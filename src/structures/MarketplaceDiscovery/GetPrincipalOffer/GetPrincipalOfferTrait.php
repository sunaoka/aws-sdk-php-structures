<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\GetPrincipalOffer;

trait GetPrincipalOfferTrait
{
    /**
     * @param GetPrincipalOfferRequest $args
     * @return GetPrincipalOfferResponse
     */
    public function getPrincipalOffer(GetPrincipalOfferRequest $args)
    {
        $result = parent::getPrincipalOffer($args->toArray());
        return new GetPrincipalOfferResponse($result->toArray());
    }
}
