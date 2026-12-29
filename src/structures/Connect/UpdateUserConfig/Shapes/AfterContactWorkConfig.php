<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateUserConfig\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ON'|'OFF'|'ON_DEMAND'|null $AfterContactWorkMode
 * @property int<0, max>|null $AfterContactWorkTimeLimit
 */
class AfterContactWorkConfig extends Shape
{
    /**
     * @param array{
     *     AfterContactWorkMode?: 'ON'|'OFF'|'ON_DEMAND'|null,
     *     AfterContactWorkTimeLimit?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
