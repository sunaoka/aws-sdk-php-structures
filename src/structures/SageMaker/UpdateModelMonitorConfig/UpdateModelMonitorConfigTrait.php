<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateModelMonitorConfig;

trait UpdateModelMonitorConfigTrait
{
    /**
     * @param UpdateModelMonitorConfigRequest $args
     * @return UpdateModelMonitorConfigResponse
     */
    public function updateModelMonitorConfig(UpdateModelMonitorConfigRequest $args)
    {
        $result = parent::updateModelMonitorConfig($args->toArray());
        return new UpdateModelMonitorConfigResponse($result->toArray());
    }
}
