<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ontologyArn
 * @property string|null $ontologyVersion
 */
class OntologyReferenceSummary extends Shape
{
    /**
     * @param array{
     *     ontologyArn: string,
     *     ontologyVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
