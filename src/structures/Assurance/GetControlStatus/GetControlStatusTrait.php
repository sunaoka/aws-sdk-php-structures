<?php

namespace Sunaoka\Aws\Structures\Assurance\GetControlStatus;

trait GetControlStatusTrait
{
    /**
     * @param GetControlStatusRequest $args
     * @return GetControlStatusResponse
     */
    public function getControlStatus(GetControlStatusRequest $args)
    {
        $result = parent::getControlStatus($args->toArray());
        return new GetControlStatusResponse($result->toArray());
    }
}
