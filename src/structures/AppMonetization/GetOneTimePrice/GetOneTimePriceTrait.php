<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetOneTimePrice;

trait GetOneTimePriceTrait
{
    /**
     * @param GetOneTimePriceRequest $args
     * @return GetOneTimePriceResponse
     */
    public function getOneTimePrice(GetOneTimePriceRequest $args)
    {
        $result = parent::getOneTimePrice($args->toArray());
        return new GetOneTimePriceResponse($result->toArray());
    }
}
