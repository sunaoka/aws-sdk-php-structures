<?php

namespace Sunaoka\Aws\Structures\Lambda\StopDurableExecutionsByFunction;

trait StopDurableExecutionsByFunctionTrait
{
    /**
     * @param StopDurableExecutionsByFunctionRequest $args
     * @return StopDurableExecutionsByFunctionResponse
     */
    public function stopDurableExecutionsByFunction(StopDurableExecutionsByFunctionRequest $args)
    {
        $result = parent::stopDurableExecutionsByFunction($args->toArray());
        return new StopDurableExecutionsByFunctionResponse($result->toArray());
    }
}
