<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AgenticContextId
 */
class GetAgenticContextRequest extends Request
{
    /**
     * @param array{AgenticContextId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
