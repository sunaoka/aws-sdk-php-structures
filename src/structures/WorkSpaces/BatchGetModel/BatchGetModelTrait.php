<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetModel;

trait BatchGetModelTrait
{
    /**
     * @param BatchGetModelRequest $args
     * @return BatchGetModelResponse
     */
    public function batchGetModel(BatchGetModelRequest $args)
    {
        $result = parent::batchGetModel($args->toArray());
        return new BatchGetModelResponse($result->toArray());
    }
}
