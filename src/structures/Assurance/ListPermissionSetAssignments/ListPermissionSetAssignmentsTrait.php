<?php

namespace Sunaoka\Aws\Structures\Assurance\ListPermissionSetAssignments;

trait ListPermissionSetAssignmentsTrait
{
    /**
     * @param ListPermissionSetAssignmentsRequest $args
     * @return ListPermissionSetAssignmentsResponse
     */
    public function listPermissionSetAssignments(ListPermissionSetAssignmentsRequest $args)
    {
        $result = parent::listPermissionSetAssignments($args->toArray());
        return new ListPermissionSetAssignmentsResponse($result->toArray());
    }
}
