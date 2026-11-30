<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DeleteAgenticContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AgenticContextId
 */
class DeleteAgenticContextRequest extends Request
{
    /**
     * @param array{AgenticContextId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
