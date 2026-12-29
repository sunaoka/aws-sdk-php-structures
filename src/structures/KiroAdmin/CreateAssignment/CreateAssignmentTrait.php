<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\CreateAssignment;

trait CreateAssignmentTrait
{
    /**
     * @param CreateAssignmentRequest $args
     * @return CreateAssignmentResponse
     */
    public function createAssignment(CreateAssignmentRequest $args)
    {
        $result = parent::createAssignment($args->toArray());
        return new CreateAssignmentResponse($result->toArray());
    }
}
