<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\PutScoringConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $status
 * @property int<0, 100>|null $weight
 */
class PolicyAchievabilitySignal extends Shape
{
    /**
     * @param array{
     *     status?: 'ENABLED'|'DISABLED'|null,
     *     weight?: int<0, 100>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
