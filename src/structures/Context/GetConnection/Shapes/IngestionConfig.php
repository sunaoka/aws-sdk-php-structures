<?php

namespace Sunaoka\Aws\Structures\Context\GetConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $roleArn
 */
class IngestionConfig extends Shape
{
    /**
     * @param array{roleArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
