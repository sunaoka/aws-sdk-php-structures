<?php

namespace Sunaoka\Aws\Structures\Context\StartTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<OntologyReference> $ontologies
 */
class ImportOntologyTaskConfiguration extends Shape
{
    /**
     * @param array{ontologies: list<OntologyReference>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
