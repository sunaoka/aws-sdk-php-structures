<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, 65535> $Port
 * @property string|null $ServerName
 */
class AgentDiscoveryDetail extends Shape
{
    /**
     * @param array{
     *     Port: int<1, 65535>,
     *     ServerName?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
