<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\CreateProfile\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'BLOCK'|'ALLOW' $recommendationsWithReferences
 */
class ReferenceTrackerConfiguration extends Shape
{
    /**
     * @param array{recommendationsWithReferences: 'BLOCK'|'ALLOW'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
