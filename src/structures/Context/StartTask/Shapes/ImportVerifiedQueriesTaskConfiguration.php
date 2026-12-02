<?php

namespace Sunaoka\Aws\Structures\Context\StartTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<InputDocument> $documents
 */
class ImportVerifiedQueriesTaskConfiguration extends Shape
{
    /**
     * @param array{documents: list<InputDocument>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
