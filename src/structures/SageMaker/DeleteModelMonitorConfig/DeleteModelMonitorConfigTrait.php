<?php

namespace Sunaoka\Aws\Structures\SageMaker\DeleteModelMonitorConfig;

trait DeleteModelMonitorConfigTrait
{
    /**
     * @param DeleteModelMonitorConfigRequest $args
     * @return DeleteModelMonitorConfigResponse
     */
    public function deleteModelMonitorConfig(DeleteModelMonitorConfigRequest $args)
    {
        $result = parent::deleteModelMonitorConfig($args->toArray());
        return new DeleteModelMonitorConfigResponse($result->toArray());
    }
}
