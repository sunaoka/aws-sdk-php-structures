<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetComment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CommentKey $key
 * @property string $code
 * @property string $message
 */
class BatchGetCommentError extends Shape
{
    /**
     * @param array{
     *     key: CommentKey,
     *     code: string,
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
