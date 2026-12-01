<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAccessControl;

trait UpdateAccessControlTrait
{
    /**
     * @param UpdateAccessControlRequest $args
     * @return UpdateAccessControlResponse
     */
    public function updateAccessControl(UpdateAccessControlRequest $args)
    {
        $result = parent::updateAccessControl($args->toArray());
        return new UpdateAccessControlResponse($result->toArray());
    }
}
