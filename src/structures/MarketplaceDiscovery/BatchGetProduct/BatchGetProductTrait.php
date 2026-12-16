<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetProduct;

trait BatchGetProductTrait
{
    /**
     * @param BatchGetProductRequest $args
     * @return BatchGetProductResponse
     */
    public function batchGetProduct(BatchGetProductRequest $args)
    {
        $result = parent::batchGetProduct($args->toArray());
        return new BatchGetProductResponse($result->toArray());
    }
}
