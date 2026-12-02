<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ChangeSetReference|null $changeSet
 */
class TaskOutput extends Shape
{
    /**
     * @param array{changeSet?: ChangeSetReference|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
