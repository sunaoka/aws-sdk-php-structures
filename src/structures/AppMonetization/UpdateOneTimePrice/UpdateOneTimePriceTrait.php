<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateOneTimePrice;

trait UpdateOneTimePriceTrait
{
    /**
     * @param UpdateOneTimePriceRequest $args
     * @return UpdateOneTimePriceResponse
     */
    public function updateOneTimePrice(UpdateOneTimePriceRequest $args)
    {
        $result = parent::updateOneTimePrice($args->toArray());
        return new UpdateOneTimePriceResponse($result->toArray());
    }
}
