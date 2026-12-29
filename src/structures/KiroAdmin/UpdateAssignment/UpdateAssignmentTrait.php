<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\UpdateAssignment;

trait UpdateAssignmentTrait
{
    /**
     * @param UpdateAssignmentRequest $args
     * @return UpdateAssignmentResponse
     */
    public function updateAssignment(UpdateAssignmentRequest $args)
    {
        $result = parent::updateAssignment($args->toArray());
        return new UpdateAssignmentResponse($result->toArray());
    }
}
