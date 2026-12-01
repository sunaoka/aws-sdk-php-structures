<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListModelMonitorExecutions;

trait ListModelMonitorExecutionsTrait
{
    /**
     * @param ListModelMonitorExecutionsRequest $args
     * @return ListModelMonitorExecutionsResponse
     */
    public function listModelMonitorExecutions(ListModelMonitorExecutionsRequest $args)
    {
        $result = parent::listModelMonitorExecutions($args->toArray());
        return new ListModelMonitorExecutionsResponse($result->toArray());
    }
}
