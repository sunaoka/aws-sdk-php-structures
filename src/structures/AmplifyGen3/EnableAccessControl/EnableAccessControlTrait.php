<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\EnableAccessControl;

trait EnableAccessControlTrait
{
    /**
     * @param EnableAccessControlRequest $args
     * @return EnableAccessControlResponse
     */
    public function enableAccessControl(EnableAccessControlRequest $args)
    {
        $result = parent::enableAccessControl($args->toArray());
        return new EnableAccessControlResponse($result->toArray());
    }
}
