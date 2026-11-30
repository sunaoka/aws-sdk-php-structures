<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListOneTimePrices;

trait ListOneTimePricesTrait
{
    /**
     * @param ListOneTimePricesRequest $args
     * @return ListOneTimePricesResponse
     */
    public function listOneTimePrices(ListOneTimePricesRequest $args)
    {
        $result = parent::listOneTimePrices($args->toArray());
        return new ListOneTimePricesResponse($result->toArray());
    }
}
