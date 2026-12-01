<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DisableAccessControl;

trait DisableAccessControlTrait
{
    /**
     * @param DisableAccessControlRequest $args
     * @return DisableAccessControlResponse
     */
    public function disableAccessControl(DisableAccessControlRequest $args)
    {
        $result = parent::disableAccessControl($args->toArray());
        return new DisableAccessControlResponse($result->toArray());
    }
}
