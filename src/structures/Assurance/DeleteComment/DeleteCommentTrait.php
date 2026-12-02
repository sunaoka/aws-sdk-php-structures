<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteComment;

trait DeleteCommentTrait
{
    /**
     * @param DeleteCommentRequest $args
     * @return DeleteCommentResponse
     */
    public function deleteComment(DeleteCommentRequest $args)
    {
        $result = parent::deleteComment($args->toArray());
        return new DeleteCommentResponse($result->toArray());
    }
}
