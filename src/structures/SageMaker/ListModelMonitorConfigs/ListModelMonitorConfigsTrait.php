<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListModelMonitorConfigs;

trait ListModelMonitorConfigsTrait
{
    /**
     * @param ListModelMonitorConfigsRequest $args
     * @return ListModelMonitorConfigsResponse
     */
    public function listModelMonitorConfigs(ListModelMonitorConfigsRequest $args)
    {
        $result = parent::listModelMonitorConfigs($args->toArray());
        return new ListModelMonitorConfigsResponse($result->toArray());
    }
}
