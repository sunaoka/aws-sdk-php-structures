<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $openHighFindingCount
 * @property int|null $openMediumFindingCount
 * @property int|null $openLowFindingCount
 */
class FailureModeFindingSeverityDetails extends Shape
{
    /**
     * @param array{
     *     openHighFindingCount?: int|null,
     *     openMediumFindingCount?: int|null,
     *     openLowFindingCount?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
