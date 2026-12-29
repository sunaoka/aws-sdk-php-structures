<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\DeleteAssignment;

trait DeleteAssignmentTrait
{
    /**
     * @param DeleteAssignmentRequest $args
     * @return DeleteAssignmentResponse
     */
    public function deleteAssignment(DeleteAssignmentRequest $args)
    {
        $result = parent::deleteAssignment($args->toArray());
        return new DeleteAssignmentResponse($result->toArray());
    }
}
