<?php

namespace Sunaoka\Aws\Structures\ECRPublic\GetPremiumRepositoryCatalogData;

trait GetPremiumRepositoryCatalogDataTrait
{
    /**
     * @param GetPremiumRepositoryCatalogDataRequest $args
     * @return GetPremiumRepositoryCatalogDataResponse
     */
    public function getPremiumRepositoryCatalogData(GetPremiumRepositoryCatalogDataRequest $args)
    {
        $result = parent::getPremiumRepositoryCatalogData($args->toArray());
        return new GetPremiumRepositoryCatalogDataResponse($result->toArray());
    }
}
