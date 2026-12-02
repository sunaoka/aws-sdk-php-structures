<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetControl;

trait BatchGetControlTrait
{
    /**
     * @param BatchGetControlRequest $args
     * @return BatchGetControlResponse
     */
    public function batchGetControl(BatchGetControlRequest $args)
    {
        $result = parent::batchGetControl($args->toArray());
        return new BatchGetControlResponse($result->toArray());
    }
}
