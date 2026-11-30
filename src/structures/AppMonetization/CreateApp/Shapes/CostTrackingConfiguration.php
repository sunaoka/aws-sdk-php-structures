<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $roleArn
 */
class CostTrackingConfiguration extends Shape
{
    /**
     * @param array{roleArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
