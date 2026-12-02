<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int $startIndex
 * @property int $endIndex
 * @property list<Reference> $references
 */
class Citation extends Shape
{
    /**
     * @param array{
     *     startIndex: int,
     *     endIndex: int,
     *     references: list<Reference>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
