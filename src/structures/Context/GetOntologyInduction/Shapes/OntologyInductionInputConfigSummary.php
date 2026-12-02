<?php

namespace Sunaoka\Aws\Structures\Context\GetOntologyInduction\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<OntologyInductionDocumentSummary>|null $documents
 */
class OntologyInductionInputConfigSummary extends Shape
{
    /**
     * @param array{documents?: list<OntologyInductionDocumentSummary>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
