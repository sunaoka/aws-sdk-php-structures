<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $totalTestRunCount
 * @property int|null $passedTestRunCount
 */
class TestRunSuccessRateDetails extends Shape
{
    /**
     * @param array{
     *     totalTestRunCount?: int|null,
     *     passedTestRunCount?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
