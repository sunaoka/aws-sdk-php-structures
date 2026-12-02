<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask\Shapes;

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
