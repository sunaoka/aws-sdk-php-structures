<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdatePermissionSet;

trait UpdatePermissionSetTrait
{
    /**
     * @param UpdatePermissionSetRequest $args
     * @return UpdatePermissionSetResponse
     */
    public function updatePermissionSet(UpdatePermissionSetRequest $args)
    {
        $result = parent::updatePermissionSet($args->toArray());
        return new UpdatePermissionSetResponse($result->toArray());
    }
}
