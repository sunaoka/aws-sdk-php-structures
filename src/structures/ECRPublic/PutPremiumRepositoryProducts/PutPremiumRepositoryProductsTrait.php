<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutPremiumRepositoryProducts;

trait PutPremiumRepositoryProductsTrait
{
    /**
     * @param PutPremiumRepositoryProductsRequest $args
     * @return PutPremiumRepositoryProductsResponse
     */
    public function putPremiumRepositoryProducts(PutPremiumRepositoryProductsRequest $args)
    {
        $result = parent::putPremiumRepositoryProducts($args->toArray());
        return new PutPremiumRepositoryProductsResponse($result->toArray());
    }
}
