<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListProfiles\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $arn
 */
class CreditPool extends Shape
{
    /**
     * @param array{arn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
