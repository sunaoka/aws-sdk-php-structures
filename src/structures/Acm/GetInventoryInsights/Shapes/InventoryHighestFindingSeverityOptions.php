<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'CERTIFICATE_TYPE'|null $GroupBy
 */
class InventoryHighestFindingSeverityOptions extends Shape
{
    /**
     * @param array{GroupBy?: 'CERTIFICATE_TYPE'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
