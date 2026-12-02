<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $from
 * @property string $to
 */
class EdgeIdentifier extends Shape
{
    /**
     * @param array{
     *     from: string,
     *     to: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
