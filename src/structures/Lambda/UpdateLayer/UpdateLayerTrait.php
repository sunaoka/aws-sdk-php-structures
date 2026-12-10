<?php

namespace Sunaoka\Aws\Structures\Lambda\UpdateLayer;

trait UpdateLayerTrait
{
    /**
     * @param UpdateLayerRequest $args
     * @return UpdateLayerResponse
     */
    public function updateLayer(UpdateLayerRequest $args)
    {
        $result = parent::updateLayer($args->toArray());
        return new UpdateLayerResponse($result->toArray());
    }
}
