<?php

namespace Sunaoka\Aws\Structures\Assurance\ListComments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'task-id' $name
 * @property list<string> $values
 */
class CommentFilter extends Shape
{
    /**
     * @param array{
     *     name: 'task-id',
     *     values: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
