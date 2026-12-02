<?php

namespace Sunaoka\Aws\Structures\Assurance\RevokePermissionSet;

trait RevokePermissionSetTrait
{
    /**
     * @param RevokePermissionSetRequest $args
     * @return RevokePermissionSetResponse
     */
    public function revokePermissionSet(RevokePermissionSetRequest $args)
    {
        $result = parent::revokePermissionSet($args->toArray());
        return new RevokePermissionSetResponse($result->toArray());
    }
}
