<?php

namespace Sunaoka\Aws\Structures\ConnectCampaignsV2\PutOutboundRequestBatch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $taskName
 * @property string|null $taskDescription
 * @property string|null $contactFlowId
 * @property string|null $quickConnectId
 * @property string|null $taskTemplateId
 * @property array<string, string>|null $attributes
 * @property array<string, TaskReference>|null $references
 * @property \Aws\Api\DateTimeResult|null $scheduledTime
 * @property string|null $previousContactId
 * @property string|null $relatedContactId
 * @property array<string, SegmentAttributeValue>|null $segmentAttributes
 */
class TaskChannelSubtypeParameters extends Shape
{
    /**
     * @param array{
     *     taskName: string,
     *     taskDescription?: string|null,
     *     contactFlowId?: string|null,
     *     quickConnectId?: string|null,
     *     taskTemplateId?: string|null,
     *     attributes?: array<string, string>|null,
     *     references?: array<string, TaskReference>|null,
     *     scheduledTime?: \Aws\Api\DateTimeResult|null,
     *     previousContactId?: string|null,
     *     relatedContactId?: string|null,
     *     segmentAttributes?: array<string, SegmentAttributeValue>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
