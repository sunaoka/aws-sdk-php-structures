<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateModelMonitorConfig;

trait CreateModelMonitorConfigTrait
{
    /**
     * @param CreateModelMonitorConfigRequest $args
     * @return CreateModelMonitorConfigResponse
     */
    public function createModelMonitorConfig(CreateModelMonitorConfigRequest $args)
    {
        $result = parent::createModelMonitorConfig($args->toArray());
        return new CreateModelMonitorConfigResponse($result->toArray());
    }
}
