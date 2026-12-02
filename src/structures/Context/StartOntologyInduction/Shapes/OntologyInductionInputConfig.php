<?php

namespace Sunaoka\Aws\Structures\Context\StartOntologyInduction\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<OntologyInductionDocument>|null $documents
 */
class OntologyInductionInputConfig extends Shape
{
    /**
     * @param array{documents?: list<OntologyInductionDocument>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
