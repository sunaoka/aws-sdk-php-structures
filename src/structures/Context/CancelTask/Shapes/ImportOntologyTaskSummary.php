<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<OntologyReferenceSummary> $ontologies
 */
class ImportOntologyTaskSummary extends Shape
{
    /**
     * @param array{ontologies: list<OntologyReferenceSummary>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
