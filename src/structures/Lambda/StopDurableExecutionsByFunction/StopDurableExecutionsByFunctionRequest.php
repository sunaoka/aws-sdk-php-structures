<?php

namespace Sunaoka\Aws\Structures\Lambda\StopDurableExecutionsByFunction;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $FunctionName
 * @property list<'RUNNING'|'PAUSED'> $ExecutionStatuses
 * @property string|null $Qualifier
 * @property \Aws\Api\DateTimeResult|null $StartedBefore
 * @property string|null $StopReason
 * @property bool|null $DryRun
 */
class StopDurableExecutionsByFunctionRequest extends Request
{
    /**
     * @param array{
     *     FunctionName: string,
     *     ExecutionStatuses: list<'RUNNING'|'PAUSED'>,
     *     Qualifier?: string|null,
     *     StartedBefore?: \Aws\Api\DateTimeResult|null,
     *     StopReason?: string|null,
     *     DryRun?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
