<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $inputQuery
 * @property list<AgenticRetrieveSourceRetriever>|null $sourceRetrievers
 */
class AgenticRetrieveAction extends Shape
{
    /**
     * @param array{
     *     inputQuery?: string|null,
     *     sourceRetrievers?: list<AgenticRetrieveSourceRetriever>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
