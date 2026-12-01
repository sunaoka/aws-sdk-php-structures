<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorConfig;

trait GetModelMonitorConfigTrait
{
    /**
     * @param GetModelMonitorConfigRequest $args
     * @return GetModelMonitorConfigResponse
     */
    public function getModelMonitorConfig(GetModelMonitorConfigRequest $args)
    {
        $result = parent::getModelMonitorConfig($args->toArray());
        return new GetModelMonitorConfigResponse($result->toArray());
    }
}
