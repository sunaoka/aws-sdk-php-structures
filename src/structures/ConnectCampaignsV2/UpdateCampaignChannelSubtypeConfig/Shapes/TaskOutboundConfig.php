<?php

namespace Sunaoka\Aws\Structures\ConnectCampaignsV2\UpdateCampaignChannelSubtypeConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $contactFlowId
 * @property string|null $taskTemplateId
 */
class TaskOutboundConfig extends Shape
{
    /**
     * @param array{
     *     contactFlowId?: string|null,
     *     taskTemplateId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
