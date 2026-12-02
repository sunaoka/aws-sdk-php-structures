<?php

namespace Sunaoka\Aws\Structures\Context\CreateOntology\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $code
 * @property string $message
 * @property int|null $line
 * @property string|null $subject
 */
class OntologyValidationIssue extends Shape
{
    /**
     * @param array{
     *     code: string,
     *     message: string,
     *     line?: int|null,
     *     subject?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
