<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateEvidence\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 */
class ControlReference extends Shape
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
