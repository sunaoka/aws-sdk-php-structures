<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetAccessControl;

trait GetAccessControlTrait
{
    /**
     * @param GetAccessControlRequest $args
     * @return GetAccessControlResponse
     */
    public function getAccessControl(GetAccessControlRequest $args)
    {
        $result = parent::getAccessControl($args->toArray());
        return new GetAccessControlResponse($result->toArray());
    }
}
