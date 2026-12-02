<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<RetrievedContext> $retrievedContext
 * @property string|null $answer
 * @property list<Citation>|null $citations
 */
class AgenticRetrieveResultEvent extends Shape
{
    /**
     * @param array{
     *     retrievedContext: list<RetrievedContext>,
     *     answer?: string|null,
     *     citations?: list<Citation>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
