<?php

namespace Sunaoka\Aws\Structures\Context\StartTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ontologyId
 * @property string|null $ontologyVersion
 */
class OntologyReference extends Shape
{
    /**
     * @param array{
     *     ontologyId: string,
     *     ontologyVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
