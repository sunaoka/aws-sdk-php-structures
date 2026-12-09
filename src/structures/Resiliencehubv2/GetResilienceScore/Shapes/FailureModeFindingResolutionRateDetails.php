<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $resolvedFindingCount
 * @property int|null $totalResolutionDays
 * @property int|null $openFindingCount
 * @property int|null $totalOpenDays
 */
class FailureModeFindingResolutionRateDetails extends Shape
{
    /**
     * @param array{
     *     resolvedFindingCount?: int|null,
     *     totalResolutionDays?: int|null,
     *     openFindingCount?: int|null,
     *     totalOpenDays?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
