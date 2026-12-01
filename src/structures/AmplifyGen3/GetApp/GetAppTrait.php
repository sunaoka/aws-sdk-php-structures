<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp;

trait GetAppTrait
{
    /**
     * @param GetAppRequest $args
     * @return GetAppResponse
     */
    public function getApp(GetAppRequest $args)
    {
        $result = parent::getApp($args->toArray());
        return new GetAppResponse($result->toArray());
    }
}
