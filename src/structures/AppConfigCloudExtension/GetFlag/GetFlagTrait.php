<?php

namespace Sunaoka\Aws\Structures\AppConfigCloudExtension\GetFlag;

trait GetFlagTrait
{
    /**
     * @param GetFlagRequest $args
     * @return GetFlagResponse
     */
    public function getFlag(GetFlagRequest $args)
    {
        $result = parent::getFlag($args->toArray());
        return new GetFlagResponse($result->toArray());
    }
}
