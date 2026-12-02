<?php

namespace Sunaoka\Aws\Structures\Athena\GetQueryResultStream;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $QueryExecutionId
 * @property string|null $Range
 */
class GetQueryResultStreamRequest extends Request
{
    /**
     * @param array{
     *     QueryExecutionId: string,
     *     Range?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
