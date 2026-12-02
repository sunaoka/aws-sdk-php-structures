<?php

namespace Sunaoka\Aws\Structures\Context\StartTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $changeSetId
 */
class ChangeSetReference extends Shape
{
    /**
     * @param array{changeSetId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
