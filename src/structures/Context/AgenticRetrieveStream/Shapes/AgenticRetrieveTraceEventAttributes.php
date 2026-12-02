<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'Planning'|'Retrieval' $step
 * @property 'IN_PROGRESS'|'SUCCEEDED'|'FAILED' $status
 * @property string $message
 * @property list<AgenticRetrieveAction>|null $actions
 * @property list<AgenticRetrieveWarning>|null $warnings
 * @property list<AgenticRetrieveFailure>|null $failures
 */
class AgenticRetrieveTraceEventAttributes extends Shape
{
    /**
     * @param array{
     *     step: 'Planning'|'Retrieval',
     *     status: 'IN_PROGRESS'|'SUCCEEDED'|'FAILED',
     *     message: string,
     *     actions?: list<AgenticRetrieveAction>|null,
     *     warnings?: list<AgenticRetrieveWarning>|null,
     *     failures?: list<AgenticRetrieveFailure>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
