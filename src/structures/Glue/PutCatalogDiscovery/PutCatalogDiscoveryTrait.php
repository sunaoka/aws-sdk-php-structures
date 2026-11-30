<?php

namespace Sunaoka\Aws\Structures\Glue\PutCatalogDiscovery;

trait PutCatalogDiscoveryTrait
{
    /**
     * @param PutCatalogDiscoveryRequest $args
     * @return PutCatalogDiscoveryResponse
     */
    public function putCatalogDiscovery(PutCatalogDiscoveryRequest $args)
    {
        $result = parent::putCatalogDiscovery($args->toArray());
        return new PutCatalogDiscoveryResponse($result->toArray());
    }
}
