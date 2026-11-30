<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAccountModels;

trait ListAccountModelsTrait
{
    /**
     * @param ListAccountModelsRequest $args
     * @return ListAccountModelsResponse
     */
    public function listAccountModels(ListAccountModelsRequest $args)
    {
        $result = parent::listAccountModels($args->toArray());
        return new ListAccountModelsResponse($result->toArray());
    }
}
