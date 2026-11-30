<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max> $Critical
 * @property int<0, max> $High
 * @property int<0, max> $Medium
 * @property int<0, max> $Low
 * @property int<0, max> $Informational
 */
class FindingCounts extends Shape
{
    /**
     * @param array{
     *     Critical: int<0, max>,
     *     High: int<0, max>,
     *     Medium: int<0, max>,
     *     Low: int<0, max>,
     *     Informational: int<0, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
