<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetControl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 */
class ControlKey extends Shape
{
    /**
     * @param array{
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
