<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorExecution;

trait GetModelMonitorExecutionTrait
{
    /**
     * @param GetModelMonitorExecutionRequest $args
     * @return GetModelMonitorExecutionResponse
     */
    public function getModelMonitorExecution(GetModelMonitorExecutionRequest $args)
    {
        $result = parent::getModelMonitorExecution($args->toArray());
        return new GetModelMonitorExecutionResponse($result->toArray());
    }
}
