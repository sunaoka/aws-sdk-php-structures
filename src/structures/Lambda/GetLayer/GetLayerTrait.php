<?php

namespace Sunaoka\Aws\Structures\Lambda\GetLayer;

trait GetLayerTrait
{
    /**
     * @param GetLayerRequest $args
     * @return GetLayerResponse
     */
    public function getLayer(GetLayerRequest $args)
    {
        $result = parent::getLayer($args->toArray());
        return new GetLayerResponse($result->toArray());
    }
}
