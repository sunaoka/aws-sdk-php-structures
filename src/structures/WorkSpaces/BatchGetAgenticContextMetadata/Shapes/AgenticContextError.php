<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticContextMetadata\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AgenticContextId
 * @property 'NOT_FOUND' $ErrorCode
 * @property string $Message
 */
class AgenticContextError extends Shape
{
    /**
     * @param array{
     *     AgenticContextId: string,
     *     ErrorCode: 'NOT_FOUND',
     *     Message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
