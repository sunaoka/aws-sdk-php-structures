<?php

namespace Sunaoka\Aws\Structures\Lambda\CreateLayer;

trait CreateLayerTrait
{
    /**
     * @param CreateLayerRequest $args
     * @return CreateLayerResponse
     */
    public function createLayer(CreateLayerRequest $args)
    {
        $result = parent::createLayer($args->toArray());
        return new CreateLayerResponse($result->toArray());
    }
}
