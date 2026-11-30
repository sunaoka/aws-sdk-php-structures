<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Arn
 * @property ResourceIdentifier|null $ResourceIdentifier
 */
class UsageTarget extends Shape
{
    /**
     * @param array{
     *     Arn?: string|null,
     *     ResourceIdentifier?: ResourceIdentifier|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
