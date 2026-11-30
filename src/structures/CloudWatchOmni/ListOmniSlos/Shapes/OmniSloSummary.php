<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListOmniSlos\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string $sloId
 * @property string $spaceId
 * @property SloServiceAttributes|null $serviceAttributes
 * @property SloObjective|null $objective
 * @property SloStateInfo|null $state
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string $sloArn
 */
class OmniSloSummary extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     sloId: string,
     *     spaceId: string,
     *     serviceAttributes?: SloServiceAttributes|null,
     *     objective?: SloObjective|null,
     *     state?: SloStateInfo|null,
     *     updatedAt: \Aws\Api\DateTimeResult,
     *     sloArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
