<?php

namespace Sunaoka\Aws\Structures\Assurance\GetEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $environmentArn
 * @property string|null $domain
 */
class EnvironmentLookup extends Shape
{
    /**
     * @param array{
     *     environmentArn?: string|null,
     *     domain?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
