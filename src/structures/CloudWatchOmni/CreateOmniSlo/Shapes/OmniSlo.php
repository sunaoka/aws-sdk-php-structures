<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property string $sloId
 * @property string|null $description
 * @property string $accountId
 * @property string $spaceId
 * @property SloServiceAttributes|null $serviceAttributes
 * @property Sli $sli
 * @property SloObjective $objective
 * @property int $revision
 * @property SloStateInfo|null $state
 * @property \Aws\Api\DateTimeResult $updatedAt
 * @property string $sloArn
 */
class OmniSlo extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     sloId: string,
     *     description?: string|null,
     *     accountId: string,
     *     spaceId: string,
     *     serviceAttributes?: SloServiceAttributes|null,
     *     sli: Sli,
     *     objective: SloObjective,
     *     revision: int,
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
