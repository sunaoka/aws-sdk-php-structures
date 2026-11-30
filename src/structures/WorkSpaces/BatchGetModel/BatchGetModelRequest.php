<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetModel;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $ModelIds
 */
class BatchGetModelRequest extends Request
{
    /**
     * @param array{ModelIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
