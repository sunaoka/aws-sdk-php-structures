<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $start
 * @property string $end
 * @property array<string, string> $services
 */
class SpendSummaryCostBreakdownEntry extends Shape
{
    /**
     * @param array{
     *     start: string,
     *     end: string,
     *     services: array<string, string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
