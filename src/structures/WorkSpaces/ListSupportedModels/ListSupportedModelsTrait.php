<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListSupportedModels;

trait ListSupportedModelsTrait
{
    /**
     * @param ListSupportedModelsRequest $args
     * @return ListSupportedModelsResponse
     */
    public function listSupportedModels(ListSupportedModelsRequest $args)
    {
        $result = parent::listSupportedModels($args->toArray());
        return new ListSupportedModelsResponse($result->toArray());
    }
}
