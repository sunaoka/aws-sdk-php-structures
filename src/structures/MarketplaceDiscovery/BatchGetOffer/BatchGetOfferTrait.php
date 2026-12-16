<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetOffer;

trait BatchGetOfferTrait
{
    /**
     * @param BatchGetOfferRequest $args
     * @return BatchGetOfferResponse
     */
    public function batchGetOffer(BatchGetOfferRequest $args)
    {
        $result = parent::batchGetOffer($args->toArray());
        return new BatchGetOfferResponse($result->toArray());
    }
}
