<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetRestoreWindow;

trait GetRestoreWindowTrait
{
    /**
     * @param GetRestoreWindowRequest $args
     * @return GetRestoreWindowResponse
     */
    public function getRestoreWindow(GetRestoreWindowRequest $args)
    {
        $result = parent::getRestoreWindow($args->toArray());
        return new GetRestoreWindowResponse($result->toArray());
    }
}
