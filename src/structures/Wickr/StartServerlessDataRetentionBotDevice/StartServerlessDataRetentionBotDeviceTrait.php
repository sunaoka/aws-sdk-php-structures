<?php

namespace Sunaoka\Aws\Structures\Wickr\StartServerlessDataRetentionBotDevice;

trait StartServerlessDataRetentionBotDeviceTrait
{
    /**
     * @param StartServerlessDataRetentionBotDeviceRequest $args
     * @return StartServerlessDataRetentionBotDeviceResponse
     */
    public function startServerlessDataRetentionBotDevice(StartServerlessDataRetentionBotDeviceRequest $args)
    {
        $result = parent::startServerlessDataRetentionBotDevice($args->toArray());
        return new StartServerlessDataRetentionBotDeviceResponse($result->toArray());
    }
}
