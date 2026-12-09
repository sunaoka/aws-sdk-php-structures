<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetScoringConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 100>|null $good
 * @property int<0, 100>|null $fair
 */
class ScoreThresholds extends Shape
{
    /**
     * @param array{
     *     good?: int<0, 100>|null,
     *     fair?: int<0, 100>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
