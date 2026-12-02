<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetComment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property list<Shapes\CommentKey> $keys
 */
class BatchGetCommentRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     keys: list<Shapes\CommentKey>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
