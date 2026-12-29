<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListAssignments;

trait ListAssignmentsTrait
{
    /**
     * @param ListAssignmentsRequest $args
     * @return ListAssignmentsResponse
     */
    public function listAssignments(ListAssignmentsRequest $args)
    {
        $result = parent::listAssignments($args->toArray());
        return new ListAssignmentsResponse($result->toArray());
    }
}
