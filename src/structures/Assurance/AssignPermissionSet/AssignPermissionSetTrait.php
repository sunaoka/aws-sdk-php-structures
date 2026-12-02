<?php

namespace Sunaoka\Aws\Structures\Assurance\AssignPermissionSet;

trait AssignPermissionSetTrait
{
    /**
     * @param AssignPermissionSetRequest $args
     * @return AssignPermissionSetResponse
     */
    public function assignPermissionSet(AssignPermissionSetRequest $args)
    {
        $result = parent::assignPermissionSet($args->toArray());
        return new AssignPermissionSetResponse($result->toArray());
    }
}
