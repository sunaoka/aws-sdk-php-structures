<?php

namespace Sunaoka\Aws\Structures\Lambda\CancelDurableExecutionJob;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $FunctionName
 * @property string $JobId
 */
class CancelDurableExecutionJobRequest extends Request
{
    /**
     * @param array{
     *     FunctionName: string,
     *     JobId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
