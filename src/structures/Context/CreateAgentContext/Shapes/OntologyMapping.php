<?php

namespace Sunaoka\Aws\Structures\Context\CreateAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ontologyId
 */
class OntologyMapping extends Shape
{
    /**
     * @param array{ontologyId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
