<?php

namespace Sunaoka\Aws\Structures\Assurance\GetPermissionSet;

trait GetPermissionSetTrait
{
    /**
     * @param GetPermissionSetRequest $args
     * @return GetPermissionSetResponse
     */
    public function getPermissionSet(GetPermissionSetRequest $args)
    {
        $result = parent::getPermissionSet($args->toArray());
        return new GetPermissionSetResponse($result->toArray());
    }
}
