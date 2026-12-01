<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAliasRouting\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'IN_PROGRESS'|'COMPLETED'|'CANCELLED' $Status
 * @property list<RoutingConfigEntry> $SourceRoutingConfig
 * @property list<RoutingConfigEntry> $TargetRoutingConfig
 * @property list<RolloutStage> $Schedule
 * @property int<0, 19> $CurrentStageIndex
 * @property \Aws\Api\DateTimeResult $StartedAt
 * @property \Aws\Api\DateTimeResult|null $EndedAt
 */
class GradualRolloutState extends Shape
{
    /**
     * @param array{
     *     Status: 'IN_PROGRESS'|'COMPLETED'|'CANCELLED',
     *     SourceRoutingConfig: list<RoutingConfigEntry>,
     *     TargetRoutingConfig: list<RoutingConfigEntry>,
     *     Schedule: list<RolloutStage>,
     *     CurrentStageIndex: int<0, 19>,
     *     StartedAt: \Aws\Api\DateTimeResult,
     *     EndedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
