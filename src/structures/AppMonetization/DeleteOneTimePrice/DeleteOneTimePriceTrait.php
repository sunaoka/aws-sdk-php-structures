<?php

namespace Sunaoka\Aws\Structures\AppMonetization\DeleteOneTimePrice;

trait DeleteOneTimePriceTrait
{
    /**
     * @param DeleteOneTimePriceRequest $args
     * @return DeleteOneTimePriceResponse
     */
    public function deleteOneTimePrice(DeleteOneTimePriceRequest $args)
    {
        $result = parent::deleteOneTimePrice($args->toArray());
        return new DeleteOneTimePriceResponse($result->toArray());
    }
}
