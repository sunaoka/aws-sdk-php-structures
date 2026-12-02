<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetComment;

trait BatchGetCommentTrait
{
    /**
     * @param BatchGetCommentRequest $args
     * @return BatchGetCommentResponse
     */
    public function batchGetComment(BatchGetCommentRequest $args)
    {
        $result = parent::batchGetComment($args->toArray());
        return new BatchGetCommentResponse($result->toArray());
    }
}
