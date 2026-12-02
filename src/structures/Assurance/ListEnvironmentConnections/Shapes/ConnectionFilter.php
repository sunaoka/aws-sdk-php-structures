<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnvironmentConnections\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'connection-type' $name
 * @property list<string> $values
 */
class ConnectionFilter extends Shape
{
    /**
     * @param array{
     *     name: 'connection-type',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
