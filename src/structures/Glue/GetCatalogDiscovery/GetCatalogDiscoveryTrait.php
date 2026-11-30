<?php

namespace Sunaoka\Aws\Structures\Glue\GetCatalogDiscovery;

trait GetCatalogDiscoveryTrait
{
    /**
     * @param GetCatalogDiscoveryRequest $args
     * @return GetCatalogDiscoveryResponse
     */
    public function getCatalogDiscovery(GetCatalogDiscoveryRequest $args)
    {
        $result = parent::getCatalogDiscovery($args->toArray());
        return new GetCatalogDiscoveryResponse($result->toArray());
    }
}
