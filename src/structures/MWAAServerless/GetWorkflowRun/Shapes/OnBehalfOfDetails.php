<?php

namespace Sunaoka\Aws\Structures\MWAAServerless\GetWorkflowRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Subject
 */
class OnBehalfOfDetails extends Shape
{
    /**
     * @param array{Subject?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
