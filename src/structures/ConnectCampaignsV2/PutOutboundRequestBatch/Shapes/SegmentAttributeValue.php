<?php

namespace Sunaoka\Aws\Structures\ConnectCampaignsV2\PutOutboundRequestBatch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $valueString
 * @property int|null $valueInteger
 * @property array<string, SegmentAttributeValue>|null $valueMap
 */
class SegmentAttributeValue extends Shape
{
    /**
     * @param array{
     *     valueString?: string|null,
     *     valueInteger?: int|null,
     *     valueMap?: array<string, SegmentAttributeValue>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
