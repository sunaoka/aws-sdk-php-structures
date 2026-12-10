<?php

namespace Sunaoka\Aws\Structures\Lambda\DeleteLayer;

trait DeleteLayerTrait
{
    /**
     * @param DeleteLayerRequest $args
     * @return DeleteLayerResponse
     */
    public function deleteLayer(DeleteLayerRequest $args)
    {
        $result = parent::deleteLayer($args->toArray());
        return new DeleteLayerResponse($result->toArray());
    }
}
