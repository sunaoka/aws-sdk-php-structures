<?php

namespace Sunaoka\Aws\Structures\ECRPublic\PutPremiumRepositoryCatalogData;

trait PutPremiumRepositoryCatalogDataTrait
{
    /**
     * @param PutPremiumRepositoryCatalogDataRequest $args
     * @return PutPremiumRepositoryCatalogDataResponse
     */
    public function putPremiumRepositoryCatalogData(PutPremiumRepositoryCatalogDataRequest $args)
    {
        $result = parent::putPremiumRepositoryCatalogData($args->toArray());
        return new PutPremiumRepositoryCatalogDataResponse($result->toArray());
    }
}
