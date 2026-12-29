<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListCreditPurchases;

trait ListCreditPurchasesTrait
{
    /**
     * @param ListCreditPurchasesRequest $args
     * @return ListCreditPurchasesResponse
     */
    public function listCreditPurchases(ListCreditPurchasesRequest $args)
    {
        $result = parent::listCreditPurchases($args->toArray());
        return new ListCreditPurchasesResponse($result->toArray());
    }
}
