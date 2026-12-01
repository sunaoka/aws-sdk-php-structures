<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAliasRouting\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 100> $Weight
 * @property \Aws\Api\DateTimeResult|null $EffectiveAt
 */
class RolloutStage extends Shape
{
    /**
     * @param array{
     *     Weight: int<0, 100>,
     *     EffectiveAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
