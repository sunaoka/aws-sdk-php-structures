<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string> $comparablesUsed
 * @property list<DroppedComparable> $comparablesDropped
 */
class AlternativesOutcome extends Shape
{
    /**
     * @param array{
     *     comparablesUsed: list<string>,
     *     comparablesDropped: list<DroppedComparable>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
