<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $framework
 * @property string $frameworkVersion
 * @property string $controlId
 * @property string $taskId
 */
class TaskKey extends Shape
{
    /**
     * @param array{
     *     framework: string,
     *     frameworkVersion: string,
     *     controlId: string,
     *     taskId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
