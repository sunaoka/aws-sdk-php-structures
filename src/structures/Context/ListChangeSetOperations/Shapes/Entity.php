<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $nodeId
 * @property EdgeIdentifier|null $edgeId
 */
class Entity extends Shape
{
    /**
     * @param array{
     *     nodeId?: string|null,
     *     edgeId?: EdgeIdentifier|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
