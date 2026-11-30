<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SeriesFindingContext|null $Series
 */
class FindingScope extends Shape
{
    /**
     * @param array{Series?: SeriesFindingContext|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
