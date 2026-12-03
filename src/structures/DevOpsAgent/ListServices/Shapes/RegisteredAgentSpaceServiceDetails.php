<?php

namespace Sunaoka\Aws\Structures\DevOpsAgent\ListServices\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $assumableRoleArn
 */
class RegisteredAgentSpaceServiceDetails extends Shape
{
    /**
     * @param array{assumableRoleArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
