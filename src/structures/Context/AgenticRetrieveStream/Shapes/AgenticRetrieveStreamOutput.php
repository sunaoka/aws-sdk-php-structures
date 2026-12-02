<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AgenticRetrieveTraceEvent|null $traceEvent
 * @property AgenticRetrieveResponseEvent|null $responseEvent
 * @property AgenticRetrieveResultEvent|null $result
 * @property AccessDeniedException|null $accessDeniedException
 * @property ResourceNotFoundException|null $resourceNotFoundException
 * @property InternalServerException|null $internalServerException
 */
class AgenticRetrieveStreamOutput extends Shape
{
    /**
     * @param array{
     *     traceEvent?: AgenticRetrieveTraceEvent|null,
     *     responseEvent?: AgenticRetrieveResponseEvent|null,
     *     result?: AgenticRetrieveResultEvent|null,
     *     accessDeniedException?: AccessDeniedException|null,
     *     resourceNotFoundException?: ResourceNotFoundException|null,
     *     internalServerException?: InternalServerException|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
