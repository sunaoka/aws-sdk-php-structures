<?php

namespace Sunaoka\Aws\Structures\ConnectCampaignsV2\UpdateCampaignChannelSubtypeConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $capacity
 * @property string|null $connectQueueId
 * @property TaskOutboundMode $outboundMode
 * @property TaskOutboundConfig $defaultOutboundConfig
 */
class TaskChannelSubtypeConfig extends Shape
{
    /**
     * @param array{
     *     capacity?: double|null,
     *     connectQueueId?: string|null,
     *     outboundMode: TaskOutboundMode,
     *     defaultOutboundConfig: TaskOutboundConfig
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
