<?php

namespace Sunaoka\Aws\Structures\Lambda\GetDurableExecutionJob;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $FunctionName
 * @property string $JobId
 */
class GetDurableExecutionJobRequest extends Request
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
