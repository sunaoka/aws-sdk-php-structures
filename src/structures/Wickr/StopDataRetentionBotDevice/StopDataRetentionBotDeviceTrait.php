<?php

namespace Sunaoka\Aws\Structures\Wickr\StopDataRetentionBotDevice;

trait StopDataRetentionBotDeviceTrait
{
    /**
     * @param StopDataRetentionBotDeviceRequest $args
     * @return StopDataRetentionBotDeviceResponse
     */
    public function stopDataRetentionBotDevice(StopDataRetentionBotDeviceRequest $args)
    {
        $result = parent::stopDataRetentionBotDevice($args->toArray());
        return new StopDataRetentionBotDeviceResponse($result->toArray());
    }
}
