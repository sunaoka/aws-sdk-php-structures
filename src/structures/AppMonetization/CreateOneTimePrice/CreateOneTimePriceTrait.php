<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateOneTimePrice;

trait CreateOneTimePriceTrait
{
    /**
     * @param CreateOneTimePriceRequest $args
     * @return CreateOneTimePriceResponse
     */
    public function createOneTimePrice(CreateOneTimePriceRequest $args)
    {
        $result = parent::createOneTimePrice($args->toArray());
        return new CreateOneTimePriceResponse($result->toArray());
    }
}
