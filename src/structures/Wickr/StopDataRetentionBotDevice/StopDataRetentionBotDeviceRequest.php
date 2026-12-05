<?php

namespace Sunaoka\Aws\Structures\Wickr\StopDataRetentionBotDevice;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $networkId
 * @property string $dataRetentionType
 */
class StopDataRetentionBotDeviceRequest extends Request
{
    /**
     * @param array{
     *     networkId: string,
     *     dataRetentionType: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
