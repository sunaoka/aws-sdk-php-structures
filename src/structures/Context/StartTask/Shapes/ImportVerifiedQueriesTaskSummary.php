<?php

namespace Sunaoka\Aws\Structures\Context\StartTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<TaskDocument> $documents
 */
class ImportVerifiedQueriesTaskSummary extends Shape
{
    /**
     * @param array{documents: list<TaskDocument>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
